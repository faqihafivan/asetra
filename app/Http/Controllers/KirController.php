<?php

namespace App\Http\Controllers;

use App\Models\AssetUnit;
use App\Models\Location;
use App\Models\SchoolSetting;
use App\Services\SemesterArchiveService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KirController extends Controller
{
    public function index(): View
    {
        $statsByLocation = DB::table('asset_units')
            ->whereNull('deleted_at')
            ->selectRaw("location_id, COUNT(*) as total_units, SUM(CASE WHEN `condition` = 'B' THEN 1 ELSE 0 END) as count_b, SUM(CASE WHEN `condition` = 'KB' THEN 1 ELSE 0 END) as count_kb, SUM(CASE WHEN `condition` = 'RB' THEN 1 ELSE 0 END) as count_rb, SUM(CASE WHEN `condition` = 'HILANG' THEN 1 ELSE 0 END) as count_hilang, SUM(unit_price) as total_value")
            ->groupBy('location_id')
            ->get()
            ->keyBy('location_id');

        $locations = Location::orderBy('name')->get()->map(function (Location $loc) use ($statsByLocation) {
            $stats = $statsByLocation->get($loc->id);
            $loc->total_units = (int) ($stats->total_units ?? 0);
            $loc->count_b = (int) ($stats->count_b ?? 0);
            $loc->count_kb = (int) ($stats->count_kb ?? 0);
            $loc->count_rb = (int) ($stats->count_rb ?? 0);
            $loc->count_hilang = (int) ($stats->count_hilang ?? 0);
            $loc->total_value = (float) ($stats->total_value ?? 0);
            return $loc;
        });

        $setting = SchoolSetting::current();

        return view('kir.index', compact('locations', 'setting'));
    }

    public function printRoom(Location $location)
    {
        $setting = SchoolSetting::current();
        $sheets = collect([$this->buildRoomSheet($location)]);

        // F4 Landscape: 215mm x 330mm => [0, 0, 609.45, 935.43] pt
        $pdf = Pdf::loadView('kir.pdf', [
            'sheets' => $sheets,
            'setting' => $setting,
            'letterheadBase64' => $this->getLetterheadBase64($setting),
            'printDate' => $this->formatIndonesianDate(),
        ])->setPaper([0, 0, 609.45, 935.43], 'landscape');

        return $pdf->stream(SemesterArchiveService::kirFilename($location->name, $setting->active_semester));
    }

    public function printAll(Request $request)
    {
        $setting = SchoolSetting::current();
        $query = Location::orderBy('name');

        if ($request->filled('room_type')) {
            $query->where('room_type', $request->room_type);
        }

        $locations = $query->get();
        $sheets = $locations
            ->filter(fn (Location $loc) => AssetUnit::where('location_id', $loc->id)->exists())
            ->map(fn (Location $loc) => $this->buildRoomSheet($loc))
            ->values();

        if ($sheets->isEmpty()) {
            $sheets = $locations->take(1)->map(fn (Location $loc) => $this->buildRoomSheet($loc));
        }

        $pdf = Pdf::loadView('kir.pdf', [
            'sheets' => $sheets,
            'setting' => $setting,
            'letterheadBase64' => $this->getLetterheadBase64($setting),
            'printDate' => $this->formatIndonesianDate(),
        ])->setPaper([0, 0, 609.45, 935.43], 'landscape');

        return $pdf->stream(SemesterArchiveService::kirFilename('Semua-Ruangan', $setting->active_semester));
    }

    public function buildRoomSheet(Location $location): array
    {
        $units = AssetUnit::with(['item', 'fundingSource'])
            ->where('location_id', $location->id)
            ->orderBy('asset_code')
            ->get();

        $utamaRows = $this->aggregateRows($units->filter(fn ($u) => ($u->item?->kir_group ?? 'utama') !== 'mobiler'));
        $mobilerRows = $this->aggregateRows($units->filter(fn ($u) => ($u->item?->kir_group ?? 'utama') === 'mobiler'));

        $totalPrice = $units->sum('unit_price');

        return [
            'location' => $location,
            'utamaRows' => $utamaRows,
            'mobilerRows' => $mobilerRows,
            'totalPrice' => $totalPrice,
            'totalQty' => $units->count(),
            'totalB' => $units->where('condition', 'B')->count(),
            'totalKB' => $units->where('condition', 'KB')->count(),
            'totalRB' => $units->where('condition', 'RB')->count(),
        ];
    }

    /**
     * Aggregate identical item batches (same item_id, purchase_year, funding_source_id)
     * while compressing unit register ranges (e.g. 001-010 or 001-005, 007-010) and B/KB/RB counts.
     */
    private function aggregateRows(Collection $units): Collection
    {
        if ($units->isEmpty()) {
            return collect();
        }

        return $units->groupBy(function (AssetUnit $u) {
            return implode('|', [
                $u->item_id,
                $u->purchase_year,
                $u->funding_source_id ?? 0,
            ]);
        })->map(function (Collection $group) {
            /** @var AssetUnit $first */
            $first = $group->first();
            $sortedCodes = $group->pluck('asset_code')->sort()->values();
            $codeDisplay = AssetUnit::formatRegisterRange($sortedCodes, true);
            $registerRange = AssetUnit::formatRegisterNumbersOnly($sortedCodes);

            $serials = $group->pluck('serial_number')->filter()->unique()->values();
            $serialDisplay = match (true) {
                $serials->isEmpty() => '-',
                $serials->count() === 1 => $serials->first(),
                $serials->count() === 2 => $serials->implode(', '),
                default => $serials->first() . ' s/d ' . $serials->last(),
            };

            $hilangCount = $group->where('condition', 'HILANG')->count();
            $ketParts = array_filter([
                $first->fundingSource?->name,
                $hilangCount > 0 ? "HILANG: {$hilangCount}" : null,
                $group->contains(fn (AssetUnit $u) => (bool) $u->is_initial_balance) ? 'Saldo Awal' : null,
            ]);

            return [
                'name' => $first->item?->name ?? '-',
                'brand' => $first->item?->brand ?: '-',
                'model_type' => $first->item?->model_type ?: '-',
                'serial_number' => $serialDisplay,
                'size' => $first->item?->size ?: '-',
                'material' => $first->item?->material ?: '-',
                'purchase_year' => $first->purchase_year,
                'asset_code' => $codeDisplay,
                'register_range' => $registerRange,
                'quantity' => $group->count(),
                'unit' => $first->item?->unit ?? 'Unit',
                'total_price' => $group->sum('unit_price'),
                'count_b' => $group->where('condition', 'B')->count(),
                'count_kb' => $group->where('condition', 'KB')->count(),
                'count_rb' => $group->where('condition', 'RB')->count(),
                'ket' => implode(', ', $ketParts) ?: '-',
            ];
        })->values();
    }

    public function getLetterheadBase64(SchoolSetting $setting): ?string
    {
        if (!$setting->letterhead_path) {
            return null;
        }
        $rel = str_replace('storage/', '', $setting->letterhead_path);
        $full = storage_path('app/public/' . $rel);
        if (!file_exists($full)) {
            return null;
        }
        $ext = pathinfo($full, PATHINFO_EXTENSION) ?: 'png';

        return 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($full));
    }

    public function formatIndonesianDate(): string
    {
        $months = [
            1 => 'JANUARI', 2 => 'FEBRUARI', 3 => 'MARET', 4 => 'APRIL',
            5 => 'MEI', 6 => 'JUNI', 7 => 'JULI', 8 => 'AGUSTUS',
            9 => 'SEPTEMBER', 10 => 'OKTOBER', 11 => 'NOVEMBER', 12 => 'DESEMBER',
        ];
        return date('d') . ' ' . $months[(int) date('n')] . ' ' . date('Y');
    }
}

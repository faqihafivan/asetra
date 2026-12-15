<?php

namespace App\Http\Controllers;

use App\Exports\ExitsExport;
use App\Exports\GenericReportExport;
use App\Exports\ItemsExport;
use App\Exports\ProcurementsExport;
use App\Models\AssetLoan;
use App\Models\AssetMutation;
use App\Models\AssetUnit;
use App\Models\Category;
use App\Models\FundingSource;
use App\Models\Item;
use App\Models\ItemExit;
use App\Models\Location;
use App\Models\Procurement;
use App\Models\ProcurementItem;
use App\Models\SchoolSetting;
use App\Models\Supplier;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\SemesterArchiveService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public const REPORT_TYPES = [
        'assets' => 'Inventaris Aset Ber-KIR & Kondisi',
        'procurement' => 'Pengadaan Barang (Sumber Dana per Barang)',
        'atk_semester' => 'Pemakaian & Ketahanan ATK per Kelas (Semester)',
        'bahan_praktik' => 'Pengeluaran Bahan Praktik Bengkel/Lab',
        'mutations' => 'Riwayat Mutasi Ruangan (BAST)',
        'loans' => 'Riwayat Peminjaman & Pengembalian Alat',
        'disposals' => 'Usulan Penghapusan Aset (Rusak Berat / Hilang)',
        'stock' => 'Rekapitulasi Stok Katalog Barang',
    ];

    public function index(Request $request): View
    {
        $type = $request->get('type', 'assets');
        if (!array_key_exists($type, self::REPORT_TYPES) && $type !== 'exit') {
            $type = 'assets';
        }

        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $fundingSources = FundingSource::orderBy('name')->get();
        $operators = User::orderBy('name')->get();
        $activeSemester = SchoolSetting::current()->active_semester;
        $selectedSemester = $request->get('semester');
        $availableSemesters = SemesterArchiveService::availableSemesters($activeSemester);

        $data = $this->getFilteredData($request, $type);
        $fundingSummary = $this->buildFundingSourceSummary($type, $data);

        return view('reports.index', compact(
            'type',
            'categories',
            'suppliers',
            'locations',
            'fundingSources',
            'operators',
            'activeSemester',
            'selectedSemester',
            'availableSemesters',
            'data',
            'fundingSummary'
        ));
    }

    public function exportPdf(Request $request)
    {
        $type = $request->get('type', 'assets');
        $semester = $request->get('semester') ?: SchoolSetting::current()->active_semester;
        $pdfBinary = $this->renderPdfBinary($request, $type);
        $filename = SemesterArchiveService::reportFilename($type, 'pdf', $semester);

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function renderPdfBinary(Request $request, string $type): string
    {
        $data = $this->getFilteredData($request, $type);
        $fundingSummary = $this->buildFundingSourceSummary($type, $data);
        $setting = SchoolSetting::current();

        if (in_array($type, ['stock', 'procurement', 'exit'], true) && view()->exists('reports.pdf_' . $type)) {
            $pdf = Pdf::loadView('reports.pdf_' . $type, [
                'data' => $data,
                'fundingSummary' => $fundingSummary,
                'filter' => $request->all(),
                'date' => date('d M Y'),
                'setting' => $setting,
            ])->setPaper('a4', 'landscape');
        } else {
            $pdf = Pdf::loadView('reports.pdf_v2', [
                'type' => $type,
                'title' => self::REPORT_TYPES[$type] ?? 'Laporan ASETRA',
                'data' => $data,
                'fundingSummary' => $fundingSummary,
                'filter' => $request->all(),
                'date' => date('d M Y'),
                'setting' => $setting,
            ])->setPaper([0, 0, 609.45, 935.43], 'landscape');
        }

        return $pdf->output();
    }

    public function exportExcel(Request $request)
    {
        $type = $request->get('type', 'assets');
        $semester = $request->get('semester') ?: SchoolSetting::current()->active_semester;
        $data = $this->getFilteredData($request, $type);
        $fundingSummary = $this->buildFundingSourceSummary($type, $data);
        $filename = SemesterArchiveService::reportFilename($type, 'xlsx', $semester);

        if ($type === 'stock') {
            return Excel::download(new ItemsExport($data), $filename);
        } elseif ($type === 'procurement') {
            return Excel::download(new ProcurementsExport($data, $fundingSummary, $request->get('semester')), $filename);
        } elseif ($type === 'exit') {
            return Excel::download(new ExitsExport($data), $filename);
        }

        return Excel::download(new GenericReportExport($type, $data, $request->all(), $fundingSummary), $filename);
    }

    public function downloadSemesterArchive(Request $request, SemesterArchiveService $archiveService, ActivityLogService $activityLogService)
    {
        $result = $archiveService->generateSemesterZip($request->get('semester'));

        $activityLogService->log(
            'export',
            "Mengunduh Paket Arsip Semester ({$result['semester']}) siap Synology Drive: {$result['filename']}",
            null,
            auth()->id(),
            ['semester' => $result['semester'], 'filename' => $result['filename']]
        );

        return response()->download($result['path'], $result['filename'])->deleteFileAfterSend(true);
    }

    public function getFilteredData(Request $request, string $type): Collection
    {
        $parsedSem = SemesterArchiveService::parseSemester($request->get('semester'));
        $effectiveStart = $request->filled('start_date') ? $request->start_date : ($parsedSem['start_date'] ?? null);
        $effectiveEnd = $request->filled('end_date') ? $request->end_date : ($parsedSem['end_date'] ?? null);

        if ($type === 'assets' || $type === 'disposals') {
            $query = AssetUnit::with(['item.category', 'location', 'fundingSource', 'creator']);
            if ($type === 'disposals') {
                $query->where(fn ($q) => $q->whereIn('condition', ['RB', 'HILANG'])->orWhere('is_disposal_proposed', true));
            }
            if ($request->filled('location_id')) {
                $query->where('location_id', $request->location_id);
            }
            if ($request->filled('funding_source_id')) {
                $query->where('funding_source_id', $request->funding_source_id);
            }
            if ($request->filled('condition')) {
                $query->where('condition', $request->condition);
            }
            if ($request->filled('purchase_year')) {
                $query->where('purchase_year', $request->purchase_year);
            } elseif ($parsedSem) {
                $query->where('purchase_year', '<=', $parsedSem['end_year']);
            }
            if ($request->filled('category_id')) {
                $query->whereHas('item', fn ($iq) => $iq->where('category_id', $request->category_id));
            }
            return $query->orderBy('asset_code')->get();
        }

        if ($type === 'stock') {
            $query = Item::with(['category', 'location']);
            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }
            if ($request->filled('location_id')) {
                $query->where('location_id', $request->location_id);
            }
            return $query->latest()->get();
        }

        if ($type === 'procurement') {
            $query = Procurement::with(['supplier', 'fundingSource', 'creator', 'items.item', 'items.fundingSource']);
            if ($effectiveStart) {
                $query->whereDate('date', '>=', $effectiveStart);
            }
            if ($effectiveEnd) {
                $query->whereDate('date', '<=', $effectiveEnd);
            }
            if ($request->filled('supplier_id')) {
                $query->where('supplier_id', $request->supplier_id);
            }
            if ($request->filled('funding_source_id')) {
                $fsId = $request->funding_source_id;
                $query->where(function ($q) use ($fsId) {
                    $q->where('funding_source_id', $fsId)
                      ->orWhereHas('items', fn ($iq) => $iq->where('funding_source_id', $fsId));
                });
            }
            if ($request->filled('operator_id')) {
                $query->where('created_by', $request->operator_id);
            }
            return $query->latest()->get();
        }

        if ($type === 'atk_semester') {
            $query = ItemExit::with(['item.category', 'location', 'creator'])
                ->whereHas('item', fn ($q) => $q->where('item_type', 'atk'));

            if ($request->filled('semester') && !$request->filled('start_date') && !$request->filled('end_date')) {
                $semValue = $request->semester;
                if ($parsedSem) {
                    $query->where(function ($q) use ($semValue, $parsedSem) {
                        $q->where('semester', $semValue)
                          ->orWhereBetween('date', [$parsedSem['start_date'], $parsedSem['end_date']]);
                    });
                } else {
                    $query->where('semester', $semValue);
                }
            } else {
                if ($request->filled('start_date')) {
                    $query->whereDate('date', '>=', $request->start_date);
                }
                if ($request->filled('end_date')) {
                    $query->whereDate('date', '<=', $request->end_date);
                }
            }

            if ($request->filled('location_id')) {
                $query->where('location_id', $request->location_id);
            }
            if ($request->filled('operator_id')) {
                $query->where('created_by', $request->operator_id);
            }
            if ($request->filled('funding_source_id')) {
                $fsId = $request->funding_source_id;
                $query->whereHas('item.procurementItems', fn ($pq) => $pq->where('funding_source_id', $fsId));
            }

            $rows = $query->orderBy('location_id')->orderBy('item_id')->orderBy('date')->orderBy('id')->get();
            $lastDateByGroup = [];

            foreach ($rows as $row) {
                $groupKey = ($row->location_id ?? $row->destination) . '|' . $row->item_id . '|' . ($row->semester ?? '');
                if (isset($lastDateByGroup[$groupKey])) {
                    $row->interval_days = Carbon::parse($lastDateByGroup[$groupKey])->diffInDays(Carbon::parse($row->date));
                } else {
                    $row->interval_days = null;
                }
                $lastDateByGroup[$groupKey] = $row->date;
            }

            return $this->attachFundingSourcesToExits($rows, $request->get('funding_source_id'));
        }

        if ($type === 'bahan_praktik' || $type === 'exit') {
            $query = ItemExit::with(['item.category', 'location', 'creator']);
            if ($type === 'bahan_praktik') {
                $query->whereHas('item', fn ($q) => $q->where('item_type', 'bahan_praktik'));
            }
            if ($request->filled('semester') && !$request->filled('start_date') && !$request->filled('end_date')) {
                $semValue = $request->semester;
                if ($parsedSem) {
                    $query->where(function ($q) use ($semValue, $parsedSem) {
                        $q->where('semester', $semValue)
                          ->orWhereBetween('date', [$parsedSem['start_date'], $parsedSem['end_date']]);
                    });
                } else {
                    $query->where('semester', $semValue);
                }
            } else {
                if ($request->filled('start_date')) {
                    $query->whereDate('date', '>=', $request->start_date);
                }
                if ($request->filled('end_date')) {
                    $query->whereDate('date', '<=', $request->end_date);
                }
            }
            if ($request->filled('location_id')) {
                $query->where('location_id', $request->location_id);
            }
            if ($request->filled('operator_id')) {
                $query->where('created_by', $request->operator_id);
            }
            if ($request->filled('funding_source_id')) {
                $fsId = $request->funding_source_id;
                $query->whereHas('item.procurementItems', fn ($pq) => $pq->where('funding_source_id', $fsId));
            }

            return $this->attachFundingSourcesToExits($query->latest('date')->get(), $request->get('funding_source_id'));
        }

        if ($type === 'mutations') {
            $query = AssetMutation::with(['assetUnit.item', 'assetUnit.fundingSource', 'fromLocation', 'toLocation', 'creator']);
            if ($effectiveStart) {
                $query->whereDate('mutation_date', '>=', $effectiveStart);
            }
            if ($effectiveEnd) {
                $query->whereDate('mutation_date', '<=', $effectiveEnd);
            }
            if ($request->filled('location_id')) {
                $locId = $request->location_id;
                $query->where(fn ($q) => $q->where('from_location_id', $locId)->orWhere('to_location_id', $locId));
            }
            if ($request->filled('funding_source_id')) {
                $fsId = $request->funding_source_id;
                $query->whereHas('assetUnit', fn ($uq) => $uq->where('funding_source_id', $fsId));
            }
            return $query->latest('mutation_date')->get();
        }

        // loans
        $query = AssetLoan::with(['assetUnit.item', 'assetUnit.location', 'assetUnit.fundingSource', 'creator', 'returner']);
        if ($effectiveStart) {
            $query->whereDate('loan_date', '>=', $effectiveStart);
        }
        if ($effectiveEnd) {
            $query->whereDate('loan_date', '<=', $effectiveEnd);
        }
        if ($request->filled('funding_source_id')) {
            $fsId = $request->funding_source_id;
            $query->whereHas('assetUnit', fn ($uq) => $uq->where('funding_source_id', $fsId));
        }
        return $query->latest('loan_date')->get();
    }

    public function buildFundingSourceSummary(string $type, Collection $data): Collection
    {
        if ($data->isEmpty() || in_array($type, ['stock', 'exit'], true)) {
            return collect();
        }

        $buckets = [];
        $pushBucket = function (string $name, int $rowsCount, int $qty, float $value) use (&$buckets): void {
            if (!isset($buckets[$name])) {
                $buckets[$name] = [
                    'name' => $name,
                    'rows_count' => 0,
                    'total_qty' => 0,
                    'total_value' => 0.0,
                ];
            }
            $buckets[$name]['rows_count'] += $rowsCount;
            $buckets[$name]['total_qty'] += $qty;
            $buckets[$name]['total_value'] += $value;
        };

        if ($type === 'assets' || $type === 'disposals') {
            foreach ($data as $unit) {
                $name = $unit->fundingSource?->name ?? 'Tanpa Sumber Dana';
                $pushBucket($name, 1, 1, (float) $unit->unit_price);
            }
        } elseif ($type === 'procurement') {
            foreach ($data as $proc) {
                if ($proc->items->isEmpty()) {
                    $name = $proc->fundingSource?->name ?? 'Tanpa Sumber Dana';
                    $pushBucket($name, 1, 1, (float) $proc->total_price);
                    continue;
                }
                foreach ($proc->items as $pi) {
                    $name = $pi->fundingSource?->name ?? $proc->fundingSource?->name ?? 'Tanpa Sumber Dana';
                    $pushBucket($name, 1, (int) $pi->quantity, (float) $pi->subtotal);
                }
            }
        } elseif ($type === 'atk_semester' || $type === 'bahan_praktik') {
            foreach ($data as $exit) {
                $name = $exit->resolved_funding_source ?? 'Tidak Tercatat';
                $pushBucket($name, 1, (int) $exit->quantity, 0.0);
            }
        } else {
            // mutations & loans
            foreach ($data as $row) {
                $name = $row->assetUnit?->fundingSource?->name ?? 'Tanpa Sumber Dana';
                $pushBucket($name, 1, 1, (float) ($row->assetUnit?->unit_price ?? 0));
            }
        }

        return collect(array_values($buckets))->sortBy('name')->values();
    }

    private function attachFundingSourcesToExits(Collection $rows, mixed $filterFundingSourceId = null): Collection
    {
        $itemIds = $rows->pluck('item_id')->filter()->unique()->values();
        if ($itemIds->isEmpty()) {
            return $rows;
        }

        $procItemsQuery = ProcurementItem::with(['fundingSource', 'procurement.fundingSource'])
            ->whereIn('item_id', $itemIds)
            ->orderByDesc('id');

        if ($filterFundingSourceId) {
            $procItemsQuery->where('funding_source_id', $filterFundingSourceId);
        }

        $sourceByItem = [];
        foreach ($procItemsQuery->get() as $pi) {
            if (isset($sourceByItem[$pi->item_id])) {
                continue;
            }
            $fsName = $pi->fundingSource?->name ?? $pi->procurement?->fundingSource?->name;
            if ($fsName) {
                $sourceByItem[$pi->item_id] = $fsName;
            }
        }

        foreach ($rows as $row) {
            $row->resolved_funding_source = $sourceByItem[$row->item_id] ?? 'Tidak Tercatat';
        }

        return $rows;
    }
}

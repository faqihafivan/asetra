<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\SchoolSetting;
use App\Services\KirReportService;
use App\Services\SemesterArchiveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KirController extends Controller
{
    public function __construct(
        private KirReportService $kirReportService,
    ) {}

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
        $pdfBinary = $this->kirReportService->renderRoomPdfBinary($location);
        $filename = SemesterArchiveService::kirFilename($location->name, $setting->active_semester);

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    public function printAll(Request $request)
    {
        $setting = SchoolSetting::current();
        $pdfBinary = $this->kirReportService->renderAllRoomsPdfBinary($request->get('room_type'));
        $filename = SemesterArchiveService::kirFilename('Semua-Ruangan', $setting->active_semester);

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    public function buildRoomSheet(Location $location): array
    {
        return $this->kirReportService->buildRoomSheet($location);
    }

    public function formatIndonesianDate(): string
    {
        return $this->kirReportService->formatIndonesianDate();
    }
}

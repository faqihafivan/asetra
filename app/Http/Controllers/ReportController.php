<?php

namespace App\Http\Controllers;

use App\Exports\ExitsExport;
use App\Exports\GenericReportExport;
use App\Exports\ItemsExport;
use App\Exports\ProcurementsExport;
use App\Jobs\GenerateSemesterArchiveJob;
use App\Models\Category;
use App\Models\FundingSource;
use App\Models\Location;
use App\Models\SchoolSetting;
use App\Models\Supplier;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\ReportQueryService;
use App\Services\SemesterArchiveService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public const REPORT_TYPES = ReportQueryService::REPORT_TYPES;

    public function __construct(
        private ReportQueryService $reportQueryService,
    ) {}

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

        $data = $this->reportQueryService->getFilteredData($request->all(), $type);
        $fundingSummary = $this->reportQueryService->buildFundingSourceSummary($type, $data);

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
        $pdfBinary = $this->reportQueryService->renderPdfBinary($request->all(), $type);
        $filename = SemesterArchiveService::reportFilename($type, 'pdf', $semester);

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function exportExcel(Request $request)
    {
        $type = $request->get('type', 'assets');
        $semester = $request->get('semester') ?: SchoolSetting::current()->active_semester;
        $data = $this->reportQueryService->getFilteredData($request->all(), $type);
        $fundingSummary = $this->reportQueryService->buildFundingSourceSummary($type, $data);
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
            Auth::id(),
            ['semester' => $result['semester'], 'filename' => $result['filename']]
        );

        return response()->download($result['path'], $result['filename'])->deleteFileAfterSend(true);
    }

    public function queueSemesterArchive(Request $request, ActivityLogService $activityLogService): RedirectResponse
    {
        $semester = $request->get('semester') ?: SchoolSetting::current()->active_semester;
        GenerateSemesterArchiveJob::dispatch($semester, Auth::id());

        $activityLogService->log(
            'export.queued',
            "Mengantrekan pembuatan Arsip Semester ({$semester}) di latar belakang",
            null,
            Auth::id(),
            ['semester' => $semester]
        );

        return redirect()->back()->with('success', "Pembuatan arsip semester ({$semester}) telah dijadwalkan di antrean sistem.");
    }

    public function getFilteredData(Request $request, string $type): Collection
    {
        return $this->reportQueryService->getFilteredData($request->all(), $type);
    }

    public function buildFundingSourceSummary(string $type, Collection $data): Collection
    {
        return $this->reportQueryService->buildFundingSourceSummary($type, $data);
    }

    public function renderPdfBinary(Request $request, string $type): string
    {
        return $this->reportQueryService->renderPdfBinary($request->all(), $type);
    }
}

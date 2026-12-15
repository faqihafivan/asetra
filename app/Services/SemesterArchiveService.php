<?php

namespace App\Services;

use App\Exports\GenericReportExport;
use App\Exports\ProcurementsExport;
use App\Http\Controllers\KirController;
use App\Http\Controllers\ReportController;
use App\Models\AssetUnit;
use App\Models\Location;
use App\Models\SchoolSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use ZipArchive;

class SemesterArchiveService
{
    public const REPORT_FILE_SLUGS = [
        'assets' => 'Inventaris-dan-Sumber-Dana',
        'procurement' => 'Pengadaan-dan-Sumber-Dana',
        'atk_semester' => 'Pemakaian-ATK-dan-Sumber-Dana',
        'bahan_praktik' => 'Bahan-Praktik-dan-Sumber-Dana',
        'mutations' => 'Mutasi-Aset-dan-Sumber-Dana',
        'loans' => 'Peminjaman-Alat-dan-Sumber-Dana',
        'disposals' => 'Usulan-Penghapusan-Aset',
        'stock' => 'Rekap-Stok-Katalog',
    ];

    public static function sanitizeSegment(string $value): string
    {
        $clean = preg_replace('/[\s\/_]+/', '-', trim($value));
        $clean = preg_replace('/[^A-Za-z0-9\-]/', '', $clean);
        $clean = preg_replace('/-+/', '-', $clean);

        return trim($clean, '-') ?: 'Umum';
    }

    /**
     * Parse semester string e.g. "Ganjil 2026/2027" or "Genap 2026/2027".
     */
    public static function parseSemester(?string $semester): ?array
    {
        if (!$semester || trim($semester) === '') {
            return null;
        }

        $trimmed = trim($semester);
        if (!preg_match('/^(Ganjil|Genap)\s+(\d{4})\/(\d{4})$/i', $trimmed, $m)) {
            return null;
        }

        $term = ucfirst(strtolower($m[1]));
        $yearStart = (int) $m[2];
        $yearEnd = (int) $m[3];

        if ($term === 'Ganjil') {
            $startDate = sprintf('%04d-07-01', $yearStart);
            $endDate = sprintf('%04d-12-31', $yearStart);
            $endYear = $yearStart;
        } else {
            $startDate = sprintf('%04d-01-01', $yearEnd);
            $endDate = sprintf('%04d-06-30', $yearEnd);
            $endYear = $yearEnd;
        }

        $label = "{$term} {$yearStart}/{$yearEnd}";

        return [
            'label' => $label,
            'term' => $term,
            'academic_year' => "{$yearStart}/{$yearEnd}",
            'start_date' => $startDate,
            'end_date' => $endDate,
            'end_year' => $endYear,
            'slug' => "{$term}-{$yearStart}-{$yearEnd}",
            'underscore_slug' => "{$term}_{$yearStart}-{$yearEnd}",
        ];
    }

    public static function availableSemesters(?string $activeSemester = null): array
    {
        $baseYear = (int) date('Y');
        $list = [];

        for ($y = $baseYear - 2; $y <= $baseYear + 1; $y++) {
            $next = $y + 1;
            $list[] = "Ganjil {$y}/{$next}";
            $list[] = "Genap {$y}/{$next}";
        }

        if ($activeSemester && !in_array($activeSemester, $list, true)) {
            array_unshift($list, $activeSemester);
        }

        return array_values(array_unique($list));
    }

    public static function kirFilename(string $roomName, ?string $semester = null, ?string $date = null): string
    {
        $roomSlug = self::sanitizeSegment($roomName);
        $parsed = self::parseSemester($semester);
        $semSlug = $parsed['slug'] ?? ($semester ? self::sanitizeSegment($semester) : 'Semua-Periode');
        $stamp = $date ?: date('Ymd');

        return "KIR_{$roomSlug}_{$semSlug}_{$stamp}.pdf";
    }

    public static function reportFilename(string $type, string $ext, ?string $semester = null, ?string $date = null): string
    {
        $parsed = self::parseSemester($semester);
        $semSlug = $parsed['slug'] ?? ($semester ? self::sanitizeSegment($semester) : 'Semua-Periode');
        $typeSlug = self::REPORT_FILE_SLUGS[$type] ?? self::sanitizeSegment($type);
        $stamp = $date ?: date('Ymd');

        return "Laporan_Semester_{$semSlug}_{$typeSlug}_{$stamp}.{$ext}";
    }

    /**
     * Build ZIP archive structured for Synology Drive per semester:
     * Arsip_ASETRA_{Semester}/
     * ├── 01_KIR_F4_Per_Ruangan/
     * ├── 02_Laporan_PDF/
     * └── 03_Laporan_Excel/
     */
    public function generateSemesterZip(?string $semesterInput = null): array
    {
        $setting = SchoolSetting::current();
        $semesterLabel = trim((string) ($semesterInput ?: $setting->active_semester ?: ('Ganjil ' . date('Y') . '/' . ((int) date('Y') + 1))));
        $parsed = self::parseSemester($semesterLabel);
        $underscoreSlug = $parsed['underscore_slug'] ?? self::sanitizeSegment($semesterLabel);
        $stamp = date('Ymd');

        $rootFolder = "Arsip_ASETRA_{$underscoreSlug}";
        $zipFilename = "{$rootFolder}_{$stamp}.zip";

        $archiveDir = storage_path('app/private/archives');
        if (!File::isDirectory($archiveDir)) {
            File::makeDirectory($archiveDir, 0755, true);
        }

        $zipPath = $archiveDir . DIRECTORY_SEPARATOR . $zipFilename;
        if (file_exists($zipPath)) {
            @unlink($zipPath);
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat arsip ZIP semester.');
        }

        $dirKir = "{$rootFolder}/01_KIR_F4_Per_Ruangan";
        $dirPdf = "{$rootFolder}/02_Laporan_PDF";
        $dirExcel = "{$rootFolder}/03_Laporan_Excel";

        $zip->addEmptyDir($rootFolder);
        $zip->addEmptyDir($dirKir);
        $zip->addEmptyDir($dirPdf);
        $zip->addEmptyDir($dirExcel);

        /** @var KirController $kirController */
        $kirController = app(KirController::class);
        $letterheadBase64 = $kirController->getLetterheadBase64($setting);
        $printDate = $kirController->formatIndonesianDate();

        // 01. KIR F4 Per Ruangan Aktif
        $locations = Location::orderBy('name')->get()->filter(
            fn (Location $loc) => AssetUnit::where('location_id', $loc->id)->exists()
        );

        foreach ($locations as $loc) {
            $sheets = collect([$kirController->buildRoomSheet($loc)]);
            $kirPdfBinary = Pdf::loadView('kir.pdf', [
                'sheets' => $sheets,
                'setting' => $setting,
                'letterheadBase64' => $letterheadBase64,
                'printDate' => $printDate,
            ])->setPaper([0, 0, 609.45, 935.43], 'landscape')->output();

            $zip->addFromString(
                "{$dirKir}/" . self::kirFilename($loc->name, $semesterLabel, $stamp),
                $kirPdfBinary
            );
        }

        /** @var ReportController $reportController */
        $reportController = app(ReportController::class);

        // 02. Laporan PDF Semester
        foreach (['assets', 'procurement', 'atk_semester', 'bahan_praktik', 'mutations'] as $type) {
            $req = Request::create('/reports/export/pdf', 'GET', [
                'type' => $type,
                'semester' => $semesterLabel,
            ]);
            $pdfBinary = $reportController->renderPdfBinary($req, $type);
            $zip->addFromString(
                "{$dirPdf}/" . self::reportFilename($type, 'pdf', $semesterLabel, $stamp),
                $pdfBinary
            );
        }

        // 03. Laporan Excel (.xlsx) Semester
        foreach (['assets', 'procurement', 'atk_semester', 'bahan_praktik'] as $type) {
            $req = Request::create('/reports/export/excel', 'GET', [
                'type' => $type,
                'semester' => $semesterLabel,
            ]);
            $data = $reportController->getFilteredData($req, $type);
            $fundingSummary = $reportController->buildFundingSourceSummary($type, $data);

            $export = $type === 'procurement'
                ? new ProcurementsExport($data, $fundingSummary, $semesterLabel)
                : new GenericReportExport($type, $data, $req->all(), $fundingSummary);

            $xlsxBinary = Excel::raw($export, ExcelFormat::XLSX);
            $zip->addFromString(
                "{$dirExcel}/" . self::reportFilename($type, 'xlsx', $semesterLabel, $stamp),
                $xlsxBinary
            );
        }

        $zip->close();

        return [
            'path' => $zipPath,
            'filename' => $zipFilename,
            'semester' => $semesterLabel,
        ];
    }
}

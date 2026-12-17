<?php

namespace App\Console\Commands;

use App\Services\SemesterArchiveService;
use Illuminate\Console\Command;

class GenerateSemesterArchiveCommand extends Command
{
    protected $signature = 'asetra:archive-semester {semester? : Periode semester, mis. "Ganjil 2026/2027"} {--output= : Direktori tujuan (mis. mount Synology Drive)}';

    protected $description = 'Generate ZIP Paket Arsip Semester (KIR F4 + Laporan PDF + Excel) siap sinkronisasi Synology Drive';

    public function handle(SemesterArchiveService $archiveService): int
    {
        $semester = $this->argument('semester');
        $outputDir = $this->option('output');

        $result = $archiveService->generateSemesterZip($semester, $outputDir ?: null);

        $this->info("Arsip semester [{$result['semester']}] berhasil dibuat: {$result['path']}");

        return self::SUCCESS;
    }
}

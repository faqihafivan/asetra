<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class BackupSystemCommand extends Command
{
    protected $signature = 'asetra:backup {--output= : Direktori penyimpanan arsip backup ZIP}';

    protected $description = 'Buat Full Backup ZIP (SQL Dump streaming + storage/app/public) untuk arsip lokal/Synology Drive';

    public function handle(BackupService $backupService): int
    {
        $outputDir = $this->option('output');
        $result = $backupService->createFullBackupZip($outputDir ?: null);

        $this->info("Full Backup ZIP ({$result['driver']}) selesai: {$result['path']}");

        return self::SUCCESS;
    }
}

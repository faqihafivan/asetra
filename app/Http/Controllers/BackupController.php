<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogService;
use App\Services\BackupService;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function __construct(
        private BackupService $backupService,
    ) {}

    public function index(): View
    {
        $metrics = $this->backupService->getStorageMetrics();

        return view('backup.index', $metrics);
    }

    public function download(ActivityLogService $logService): BinaryFileResponse
    {
        $backup = $this->backupService->createFullBackupZip();

        $logService->log('backup.full_zip', "Mengunduh Full Backup ZIP ({$backup['filename']})");

        return response()->download($backup['path'], $backup['filename'])->deleteFileAfterSend(true);
    }

    public function downloadDatabase(ActivityLogService $logService): StreamedResponse
    {
        $dbName = config('database.connections.' . \Illuminate\Support\Facades\DB::connection()->getName() . '.database') ?? 'asetra';
        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', basename((string) $dbName));
        $fileName = 'backup_db_' . $safeName . '_' . date('Ymd_His') . '.sql';

        $logService->log('backup.database', "Mengunduh Backup Database ({$fileName})");

        $response = new StreamedResponse(function () {
            $handle = fopen('php://output', 'wb');
            if ($handle !== false) {
                $this->backupService->streamSqlDumpToHandle($handle);
                fclose($handle);
            }
        });

        $response->headers->set('Content-Type', 'application/sql');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

        return $response;
    }
}

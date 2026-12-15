<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class BackupController extends Controller
{
    public function index(): View
    {
        $galleryPath = storage_path('app/public');
        $photoCount = 0;
        $totalBytes = 0;

        if (is_dir($galleryPath)) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($galleryPath));
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getFilename() !== '.gitignore') {
                    $photoCount++;
                    $totalBytes += $file->getSize();
                }
            }
        }

        $storageSizeMb = round($totalBytes / 1048576, 2);

        return view('backup.index', compact('photoCount', 'storageSizeMb'));
    }

    /**
     * Full Backup ZIP containing database dump + entire storage/app/public (gallery, invoices, letterhead).
     */
    public function download(ActivityLogService $logService): BinaryFileResponse
    {
        $tempDir = storage_path('app/temp');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $timestamp = date('Ymd_His');
        $zipName = "asetra_full_backup_{$timestamp}.zip";
        $zipPath = $tempDir . DIRECTORY_SEPARATOR . $zipName;

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Tidak dapat membuat file arsip backup ZIP.');
        }

        // 1. Add Database Dump
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            $dbFile = config('database.connections.sqlite.database');
            if ($dbFile && $dbFile !== ':memory:' && file_exists($dbFile)) {
                $zip->addFile($dbFile, "database/database_{$timestamp}.sqlite");
            } else {
                $zip->addFromString("database/backup_{$timestamp}.sql", $this->generateSqlDump());
            }
        } else {
            $zip->addFromString("database/backup_{$timestamp}.sql", $this->generateSqlDump());
        }

        // 2. Add storage/app/public directory recursively
        $publicStorage = storage_path('app/public');
        if (is_dir($publicStorage)) {
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($publicStorage, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $file) {
                if (!$file->isDir() && $file->getFilename() !== '.gitignore') {
                    $filePath = $file->getRealPath();
                    $relativePath = 'storage_public/' . ltrim(str_replace($publicStorage, '', $filePath), DIRECTORY_SEPARATOR);
                    $relativePath = str_replace('\\', '/', $relativePath);
                    $zip->addFile($filePath, $relativePath);
                }
            }
        }

        $zip->addFromString('README_BACKUP.txt', "ASETRA v2.1 Full Backup\nTanggal: " . date('Y-m-d H:i:s') . "\nDriver DB: {$driver}\n");
        $zip->close();

        $logService->log('backup.full_zip', "Mengunduh Full Backup ZIP ({$zipName})");

        return response()->download($zipPath, $zipName)->deleteFileAfterSend(true);
    }

    /**
     * Download SQL database backup only.
     */
    public function downloadDatabase(ActivityLogService $logService): StreamedResponse
    {
        $dbName = config('database.connections.' . DB::connection()->getName() . '.database') ?? 'asetra';
        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', basename((string) $dbName));
        $fileName = 'backup_db_' . $safeName . '_' . date('Ymd_His') . '.sql';

        $logService->log('backup.database', "Mengunduh Backup Database ({$fileName})");

        $sql = $this->generateSqlDump();

        $response = new StreamedResponse(function () use ($sql) {
            echo $sql;
        });

        $response->headers->set('Content-Type', 'application/sql');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

        return $response;
    }

    private function generateSqlDump(): string
    {
        $driver = DB::connection()->getDriverName();
        $out = "-- ASETRA v2.1 Database Backup\n";
        $out .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $out .= "-- Driver: {$driver}\n\n";

        if ($driver === 'mysql' || $driver === 'mariadb') {
            $dbName = config('database.connections.' . DB::connection()->getName() . '.database');
            $out .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
            $tables = DB::select('SHOW TABLES');
            $key = 'Tables_in_' . $dbName;

            foreach ($tables as $table) {
                $tableArray = (array) $table;
                $tableName = $table->$key ?? reset($tableArray);
                if (!$tableName) {
                    continue;
                }

                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`")[0];
                $createStatement = $createTable->{'Create Table'} ?? $createTable->{'Create View'} ?? '';
                $out .= "DROP TABLE IF EXISTS `{$tableName}`;\n{$createStatement};\n\n";
                $out .= $this->dumpTableRows($tableName);
            }
            $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
        } else {
            // Portable SQLite / generic SQL dump
            $tables = DB::select("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            foreach ($tables as $table) {
                $out .= "DROP TABLE IF EXISTS `{$table->name}`;\n{$table->sql};\n\n";
                $out .= $this->dumpTableRows($table->name);
            }
        }

        return $out;
    }

    private function dumpTableRows(string $tableName): string
    {
        $rows = DB::table($tableName)->get();
        if ($rows->isEmpty()) {
            return '';
        }

        $out = '';
        $firstRow = (array) $rows->first();
        $columns = array_keys($firstRow);
        $escapedColumns = array_map(fn ($c) => "`{$c}`", $columns);
        $insertPrefix = "INSERT INTO `{$tableName}` (" . implode(', ', $escapedColumns) . ") VALUES \n";

        $out .= $insertPrefix;
        $rowLines = [];

        foreach ($rows as $idx => $row) {
            $values = [];
            foreach ($columns as $col) {
                $val = $row->$col;
                $values[] = is_null($val) ? 'NULL' : "'" . addslashes((string) $val) . "'";
            }
            $rowLines[] = '(' . implode(', ', $values) . ')';

            if (($idx + 1) % 100 === 0) {
                $out .= implode(",\n", $rowLines) . ";\n\n";
                if ($idx + 1 < $rows->count()) {
                    $out .= $insertPrefix;
                }
                $rowLines = [];
            }
        }

        if (count($rowLines) > 0) {
            $out .= implode(",\n", $rowLines) . ";\n\n";
        }

        return $out;
    }
}

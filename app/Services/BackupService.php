<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ZipArchive;

class BackupService
{
    public function getStorageMetrics(): array
    {
        $galleryPath = storage_path('app/public');
        $photoCount = 0;
        $totalBytes = 0;

        if (is_dir($galleryPath)) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($galleryPath, RecursiveDirectoryIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getFilename() !== '.gitignore') {
                    $photoCount++;
                    $totalBytes += $file->getSize();
                }
            }
        }

        return [
            'photoCount' => $photoCount,
            'storageSizeMb' => round($totalBytes / 1048576, 2),
        ];
    }

    /**
     * Create full system backup ZIP (SQL dump + storage/app/public) into target directory.
     */
    public function createFullBackupZip(?string $targetDirectory = null): array
    {
        $tempDir = $targetDirectory ?: storage_path('app/temp');
        if (!File::isDirectory($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        $timestamp = date('Ymd_His');
        $zipName = "asetra_full_backup_{$timestamp}.zip";
        $zipPath = rtrim($tempDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $zipName;

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Tidak dapat membuat file arsip backup ZIP.');
        }

        $driver = DB::connection()->getDriverName();
        $sqlDumpFile = null;

        if ($driver === 'sqlite') {
            $dbFile = config('database.connections.sqlite.database');
            if ($dbFile && $dbFile !== ':memory:' && file_exists($dbFile)) {
                $zip->addFile($dbFile, "database/database_{$timestamp}.sqlite");
            } else {
                $sqlDumpFile = $this->writeSqlDumpToTempFile($tempDir, $timestamp);
                $zip->addFile($sqlDumpFile, "database/backup_{$timestamp}.sql");
            }
        } else {
            $sqlDumpFile = $this->writeSqlDumpToTempFile($tempDir, $timestamp);
            $zip->addFile($sqlDumpFile, "database/backup_{$timestamp}.sql");
        }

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

        $zip->addFromString('README_BACKUP.txt', "ASETRA v2.2 Full Backup\nTanggal: " . date('Y-m-d H:i:s') . "\nDriver DB: {$driver}\n");
        $zip->close();

        if ($sqlDumpFile && file_exists($sqlDumpFile)) {
            @unlink($sqlDumpFile);
        }

        return [
            'path' => $zipPath,
            'filename' => $zipName,
            'driver' => $driver,
        ];
    }

    /**
     * Stream SQL dump directly to an output handle (memory-safe for large datasets).
     */
    public function streamSqlDumpToHandle($handle): void
    {
        $driver = DB::connection()->getDriverName();

        // Try native mysqldump first when using MySQL/MariaDB in production Proxmox
        if (in_array($driver, ['mysql', 'mariadb'], true) && $this->tryNativeMysqlDump($handle)) {
            return;
        }

        fwrite($handle, "-- ASETRA v2.2 Streaming Database Backup\n");
        fwrite($handle, '-- Generated: ' . date('Y-m-d H:i:s') . "\n");
        fwrite($handle, "-- Driver: {$driver}\n\n");

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $dbName = config('database.connections.' . DB::connection()->getName() . '.database');
            fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n\n");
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
                fwrite($handle, "DROP TABLE IF EXISTS `{$tableName}`;\n{$createStatement};\n\n");
                $this->streamTableRows($tableName, $handle);
            }
            fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
        } else {
            $tables = DB::select("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            foreach ($tables as $table) {
                fwrite($handle, "DROP TABLE IF EXISTS `{$table->name}`;\n{$table->sql};\n\n");
                $this->streamTableRows($table->name, $handle);
            }
        }
    }

    private function writeSqlDumpToTempFile(string $tempDir, string $timestamp): string
    {
        $dumpPath = rtrim($tempDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . "dump_{$timestamp}_" . uniqid() . '.sql';
        $handle = fopen($dumpPath, 'wb');
        if ($handle === false) {
            throw new \RuntimeException('Gagal membuka berkas sementara untuk SQL dump.');
        }

        try {
            $this->streamSqlDumpToHandle($handle);
        } finally {
            fclose($handle);
        }

        return $dumpPath;
    }

    private function tryNativeMysqlDump($handle): bool
    {
        $connName = DB::connection()->getName();
        $cfg = config("database.connections.{$connName}", []);
        if (empty($cfg['database']) || empty($cfg['username'])) {
            return false;
        }

        $tmpFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'asetra_mysqldump_' . uniqid() . '.sql';

        $args = [
            'mysqldump',
            '--single-transaction',
            '--quick',
            '--skip-lock-tables',
            '-h', (string) ($cfg['host'] ?? '127.0.0.1'),
            '-P', (string) ($cfg['port'] ?? 3306),
            '-u', (string) $cfg['username'],
            (string) $cfg['database'],
        ];

        $env = [];
        if (!empty($cfg['password'])) {
            $env['MYSQL_PWD'] = (string) $cfg['password'];
        }

        $result = Process::env($env)->timeout(120)->run($args);
        if (!$result->successful() || trim($result->output()) === '') {
            if (file_exists($tmpFile)) {
                @unlink($tmpFile);
            }

            return false;
        }

        fwrite($handle, $result->output());

        return true;
    }

    private function streamTableRows(string $tableName, $handle): void
    {
        $batch = [];
        $columns = null;
        $insertPrefix = null;

        foreach (DB::table($tableName)->cursor() as $row) {
            $rowArr = (array) $row;
            if ($columns === null) {
                $columns = array_keys($rowArr);
                $escapedColumns = array_map(fn ($c) => "`{$c}`", $columns);
                $insertPrefix = "INSERT INTO `{$tableName}` (" . implode(', ', $escapedColumns) . ") VALUES \n";
            }

            $values = [];
            foreach ($columns as $col) {
                $val = $rowArr[$col];
                $values[] = is_null($val) ? 'NULL' : "'" . addslashes((string) $val) . "'";
            }
            $batch[] = '(' . implode(', ', $values) . ')';

            if (count($batch) >= 200) {
                fwrite($handle, $insertPrefix . implode(",\n", $batch) . ";\n\n");
                $batch = [];
            }
        }

        if (count($batch) > 0 && $insertPrefix !== null) {
            fwrite($handle, $insertPrefix . implode(",\n", $batch) . ";\n\n");
        }
    }
}

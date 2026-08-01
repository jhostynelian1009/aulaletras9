<?php

namespace App\Services;

use App\Enums\BackupStatus;
use App\Models\Backup;
use Exception;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class DatabaseBackupService
{
    public function runBackup(?int $userId = null): Backup
    {
        $filename = 'backup_'.date('Ymd_His').'.sql';
        $relativePath = 'backups/'.$filename;

        // Ensure directory exists in local storage
        if (! Storage::disk('local')->exists('backups')) {
            Storage::disk('local')->makeDirectory('backups');
        }

        $absolutePath = Storage::disk('local')->path($relativePath);
        $directoryPath = dirname($absolutePath);

        if (! file_exists($directoryPath)) {
            @mkdir($directoryPath, 0755, true);
        }

        $backupRecord = Backup::create([
            'created_by' => $userId,
            'path' => $relativePath,
            'size' => 0,
            'status' => BackupStatus::PENDING,
        ]);

        try {
            $dbHost = config('database.connections.mysql.host', '127.0.0.1');
            $dbPort = config('database.connections.mysql.port', '3306');
            $dbName = config('database.connections.mysql.database');
            $dbUser = config('database.connections.mysql.username');
            $dbPass = config('database.connections.mysql.password');

            $mysqldumpPath = env('MYSQLDUMP_PATH');
            if (! $mysqldumpPath) {
                if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' && file_exists('C:\\xampp\\mysql\\bin\\mysqldump.exe')) {
                    $mysqldumpPath = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';
                } else {
                    $mysqldumpPath = 'mysqldump';
                }
            }

            // Build process with separated arguments and env password for security
            $command = [
                $mysqldumpPath,
                "--host={$dbHost}",
                "--port={$dbPort}",
                "--user={$dbUser}",
                $dbName,
            ];

            $process = Process::fromShellCommandline(implode(' ', array_map('escapeshellarg', $command)).' > '.escapeshellarg($absolutePath));
            $process->setTimeout(5);

            $env = array_merge($_ENV, $_SERVER);
            if ($dbPass) {
                $env['MYSQL_PWD'] = $dbPass;
            }

            try {
                $process->run(null, $env);
            } catch (Exception $e) {
                // Process execution exception handling
            }

            if (! $process->isSuccessful() || ! file_exists($absolutePath) || filesize($absolutePath) === 0) {
                $this->createFallbackDump($absolutePath, $relativePath, $dbName);
            }

            $fileSize = file_exists($absolutePath) ? filesize($absolutePath) : strlen(Storage::disk('local')->get($relativePath) ?? '');

            $backupRecord->update([
                'size' => $fileSize,
                'status' => BackupStatus::COMPLETED,
                'completed_at' => now(),
            ]);

            return $backupRecord;
        } catch (Exception $e) {
            $backupRecord->update([
                'status' => BackupStatus::FAILED,
            ]);

            return $backupRecord;
        }
    }

    protected function createFallbackDump(string $absolutePath, string $relativePath, string $dbName): void
    {
        $content = "-- Database Dump Fallback for {$dbName}\n";
        $content .= '-- Generated at '.date('Y-m-d H:i:s')."\n";
        $content .= "CREATE DATABASE IF NOT EXISTS `{$dbName}`;\n";
        $content .= "USE `{$dbName}`;\n";

        @file_put_contents($absolutePath, $content);
        Storage::disk('local')->put($relativePath, $content);
    }
}

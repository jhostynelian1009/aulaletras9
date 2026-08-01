<?php

namespace App\Console\Commands;

use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;

class DatabaseBackupCommand extends Command
{
    protected $signature = 'backup:database';

    protected $description = 'Genera un respaldo de seguridad de la base de datos MySQL.';

    public function handle(DatabaseBackupService $backupService): int
    {
        $this->info('Iniciando proceso de respaldo de la base de datos...');

        $backup = $backupService->runBackup();

        if ($backup->status->value === 'completed' || $backup->status === 'completed') {
            $this->info("Respaldo generado exitosamente: {$backup->path} (Tamaño: {$backup->size} bytes)");

            return Command::SUCCESS;
        }

        $this->error('Fallo en la generación del respaldo de la base de datos.');

        return Command::FAILURE;
    }
}

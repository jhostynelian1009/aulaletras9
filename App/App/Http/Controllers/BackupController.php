<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use App\Policies\BackupPolicy;
use App\Services\DatabaseBackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function index()
    {
        if (! (new BackupPolicy)->viewAny(Auth::user())) {
            abort(403, 'Solo administradores pueden acceder a la gestión de respaldos.');
        }

        $backups = Backup::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('backups.index', compact('backups'));
    }

    public function store(DatabaseBackupService $backupService): RedirectResponse
    {
        $user = Auth::user();

        if (! (new BackupPolicy)->create($user)) {
            abort(403, 'Solo administradores pueden generar respaldos de seguridad.');
        }

        $backup = $backupService->runBackup($user->id);

        if ($backup->status->value === 'completed' || $backup->status === 'completed') {
            return back()->with('success', 'Respaldo de base de datos generado exitosamente.');
        }

        return back()->withErrors(['error' => 'Ocurrió un inconveniente durante la generación del respaldo.']);
    }

    public function download(Backup $backup): StreamedResponse|RedirectResponse
    {
        if (! (new BackupPolicy)->download(Auth::user(), $backup)) {
            abort(403, 'Solo administradores pueden descargar respaldos de seguridad.');
        }

        if (! Storage::disk('local')->exists($backup->path)) {
            return back()->withErrors(['error' => 'El archivo de respaldo solicitado no se encuentra en el almacenamiento.']);
        }

        return Storage::disk('local')->download($backup->path);
    }
}

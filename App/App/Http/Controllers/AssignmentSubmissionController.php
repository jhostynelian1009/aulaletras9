<?php

namespace App\Http\Controllers;

use App\Enums\ActivityType;
use App\Enums\SubmissionStatus;
use App\Http\Requests\GradeAssignmentRequest;
use App\Http\Requests\StoreAssignmentSubmissionRequest;
use App\Models\Activity;
use App\Models\AssignmentSubmission;
use App\Policies\AssignmentSubmissionPolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentSubmissionController extends Controller
{
    public function show(Activity $activity)
    {
        $user = Auth::user();

        if (! (new AssignmentSubmissionPolicy)->submit($user, $activity)) {
            abort(403, 'Solo estudiantes autorizados pueden acceder a la entrega de tareas.');
        }

        $submission = AssignmentSubmission::where('activity_id', $activity->id)
            ->where('student_id', $user->id)
            ->first();

        return view('assignments.show', compact('activity', 'submission'));
    }

    public function store(StoreAssignmentSubmissionRequest $request, Activity $activity): RedirectResponse
    {
        $user = Auth::user();

        if (! (new AssignmentSubmissionPolicy)->submit($user, $activity)) {
            abort(403, 'Solo estudiantes matriculados pueden enviar tareas.');
        }

        if ($activity->type !== ActivityType::ASSIGNMENT) {
            abort(400, 'Esta actividad no es una tarea de entrega.');
        }

        $now = now();
        if ($activity->due_at && $now->gt($activity->due_at) && ! $activity->allow_late_submissions) {
            return back()->withErrors(['error' => 'El plazo de entrega para esta tarea ha finalizado.']);
        }

        if (! $request->filled('text_answer') && ! $request->hasFile('file')) {
            return back()->withErrors(['text_answer' => 'Debe ingresar una respuesta escrita o adjuntar un archivo PDF.']);
        }

        return DB::transaction(function () use ($request, $activity, $user) {
            $submission = AssignmentSubmission::where('activity_id', $activity->id)
                ->where('student_id', $user->id)
                ->lockForUpdate()
                ->first();

            if ($submission && $submission->status === SubmissionStatus::GRADED) {
                return back()->withErrors(['error' => 'La tarea ya ha sido calificada y no se puede modificar.']);
            }

            $filePath = $submission ? $submission->file_path : null;

            if ($request->hasFile('file')) {
                if ($filePath && Storage::disk('local')->exists($filePath)) {
                    Storage::disk('local')->delete($filePath);
                }
                $filePath = $request->file('file')->store('academic_files', 'local');
            }

            $submissionData = [
                'activity_id' => $activity->id,
                'student_id' => $user->id,
                'text_answer' => $request->input('text_answer'),
                'file_path' => $filePath,
                'status' => SubmissionStatus::SUBMITTED,
                'submitted_at' => now(),
            ];

            if ($submission) {
                $submission->update($submissionData);
                $msg = 'Entrega de tarea actualizada correctamente.';
            } else {
                AssignmentSubmission::create($submissionData);
                $msg = 'Tarea entregada exitosamente.';
            }

            return back()->with('success', $msg);
        });
    }

    public function download(AssignmentSubmission $submission): StreamedResponse|RedirectResponse
    {
        $user = Auth::user();

        if (! (new AssignmentSubmissionPolicy)->view($user, $submission)) {
            abort(403, 'No tiene autorización para descargar este archivo.');
        }

        if (! $submission->file_path || ! Storage::disk('local')->exists($submission->file_path)) {
            return back()->withErrors(['error' => 'El archivo adjunto no se encuentra disponible.']);
        }

        return Storage::disk('local')->download($submission->file_path, "entrega_{$submission->student_id}.pdf");
    }

    public function grade(GradeAssignmentRequest $request, AssignmentSubmission $submission): RedirectResponse
    {
        $user = Auth::user();

        if (! (new AssignmentSubmissionPolicy)->grade($user, $submission)) {
            abort(403, 'Solo el docente asignado a esta materia puede calificar las entregas.');
        }

        $validated = $request->validated();

        DB::transaction(function () use ($submission, $validated, $user) {
            $submission->update([
                'score' => $validated['score'],
                'feedback' => $validated['feedback'] ?? null,
                'status' => SubmissionStatus::GRADED,
                'graded_by' => $user->id,
                'graded_at' => now(),
            ]);
        });

        return back()->with('success', 'Entrega calificada exitosamente.');
    }
}

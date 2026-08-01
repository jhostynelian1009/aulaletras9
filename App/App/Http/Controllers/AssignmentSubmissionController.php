<?php

namespace App\Http\Controllers;

use App\Enums\ActivityType;
use App\Enums\SubmissionStatus;
use App\Enums\UserRole;
use App\Models\Activity;
use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentSubmissionController extends Controller
{
    public function show(Activity $activity)
    {
        $user = Auth::user();

        if ($user->role !== UserRole::STUDENT) {
            abort(403, 'Solo estudiantes pueden acceder a la entrega de tareas.');
        }

        $submission = AssignmentSubmission::where('activity_id', $activity->id)
            ->where('student_id', $user->id)
            ->first();

        return view('assignments.show', compact('activity', 'submission'));
    }

    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $user = Auth::user();

        if ($user->role !== UserRole::STUDENT) {
            abort(403, 'Solo estudiantes pueden enviar tareas.');
        }

        if ($activity->type !== ActivityType::ASSIGNMENT) {
            abort(400, 'Esta actividad no es una tarea de entrega.');
        }

        $isEnrolled = Enrollment::where('student_id', $user->id)
            ->where('parallel_id', $activity->unit->teachingAssignment->parallel_id)
            ->where('status', 'active')
            ->exists();

        if (! $isEnrolled) {
            abort(403, 'No está matriculado en este paralelo.');
        }

        $now = now();
        if ($activity->due_at && $now->gt($activity->due_at) && ! $activity->allow_late_submissions) {
            return back()->withErrors(['error' => 'El plazo de entrega para esta tarea ha finalizado.']);
        }

        $request->validate([
            'text_answer' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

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

        $canDownload = false;

        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            $canDownload = true;
        } elseif ($user->role === UserRole::TEACHER) {
            $canDownload = $submission->activity->unit->teachingAssignment->teacher_id === $user->id;
        } elseif ($user->role === UserRole::STUDENT) {
            $canDownload = $submission->student_id === $user->id;
        }

        if (! $canDownload) {
            abort(403, 'No tiene autorización para descargar este archivo.');
        }

        if (! $submission->file_path || ! Storage::disk('local')->exists($submission->file_path)) {
            return back()->withErrors(['error' => 'El archivo adjunto no se encuentra disponible.']);
        }

        return Storage::disk('local')->download($submission->file_path, "entrega_{$submission->student_id}.pdf");
    }

    public function grade(Request $request, AssignmentSubmission $submission): RedirectResponse
    {
        $user = Auth::user();

        if ($user->role !== UserRole::TEACHER || $submission->activity->unit->teachingAssignment->teacher_id !== $user->id) {
            abort(403, 'Solo el docente asignado a esta materia puede calificar las entregas.');
        }

        $validated = $request->validate([
            'score' => ['required', 'numeric', 'min:0', 'max:'.$submission->activity->max_score],
            'feedback' => ['nullable', 'string'],
        ]);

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

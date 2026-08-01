<?php

namespace App\Http\Controllers;

use App\Enums\ActivityStatus;
use App\Enums\QuizAttemptStatus;
use App\Enums\UserRole;
use App\Models\Activity;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Services\QuizGradingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizAttemptController extends Controller
{
    public function show(Activity $activity)
    {
        $user = Auth::user();

        if ($user->role !== UserRole::STUDENT) {
            abort(403, 'Solo estudiantes pueden realizar intentos de cuestionarios.');
        }

        if ($activity->status !== ActivityStatus::PUBLISHED) {
            abort(403, 'El cuestionario no se encuentra disponible.');
        }

        // Verify active enrollment
        $isEnrolled = Enrollment::where('student_id', $user->id)
            ->where('parallel_id', $activity->unit->teachingAssignment->parallel_id)
            ->where('status', 'active')
            ->exists();

        if (! $isEnrolled) {
            abort(403, 'No está matriculado activamente en este paralelo.');
        }

        // Verify time window
        $now = now();
        if ($activity->opens_at && $now->lt($activity->opens_at)) {
            return back()->withErrors(['error' => 'El cuestionario aún no ha abierto.']);
        }
        if ($activity->due_at && $now->gt($activity->due_at) && ! $activity->allow_late_submissions) {
            return back()->withErrors(['error' => 'El plazo para realizar este cuestionario ha finalizado.']);
        }

        $attemptsCount = QuizAttempt::where('activity_id', $activity->id)
            ->where('student_id', $user->id)
            ->count();

        if ($attemptsCount >= $activity->attempts_allowed) {
            return back()->withErrors(['error' => 'Ha alcanzado el límite máximo de intentos permitidos para esta evaluación.']);
        }

        // Load questions WITHOUT exposing correct answers to student
        $activity->load(['questions' => function ($q) {
            $q->orderBy('position')->select(['id', 'activity_id', 'prompt', 'type', 'points', 'position']);
        }, 'questions.options' => function ($q) {
            $q->orderBy('position')->select(['id', 'question_id', 'text', 'position']);
        }]);

        return view('quizzes.attempt', compact('activity', 'attemptsCount'));
    }

    public function submit(Request $request, Activity $activity, QuizGradingService $gradingService): RedirectResponse
    {
        $user = Auth::user();

        if ($user->role !== UserRole::STUDENT) {
            abort(403, 'Solo estudiantes pueden enviar respuestas.');
        }

        if ($activity->status !== ActivityStatus::PUBLISHED) {
            abort(403, 'El cuestionario no está publicado.');
        }

        $now = now();
        if ($activity->due_at && $now->gt($activity->due_at) && ! $activity->allow_late_submissions) {
            return back()->withErrors(['error' => 'El plazo para enviar este cuestionario ha finalizado.']);
        }

        return DB::transaction(function () use ($request, $activity, $user, $gradingService) {
            $existingAttempts = QuizAttempt::where('activity_id', $activity->id)
                ->where('student_id', $user->id)
                ->lockForUpdate()
                ->get();

            if ($existingAttempts->count() >= $activity->attempts_allowed) {
                return back()->withErrors(['error' => 'Ha alcanzado el límite máximo de intentos permitidos.']);
            }

            $attemptNumber = $existingAttempts->count() + 1;

            $attempt = QuizAttempt::create([
                'activity_id' => $activity->id,
                'student_id' => $user->id,
                'number' => $attemptNumber,
                'status' => QuizAttemptStatus::IN_PROGRESS,
                'score' => 0.00,
            ]);

            $gradingService->gradeAndSaveAttempt($attempt, $request->input('answers', []));

            return redirect()->route('grades.index')->with('success', "Cuestionario completado exitosamente. Nota obtenida: {$attempt->fresh()->score} / {$activity->max_score}");
        });
    }
}

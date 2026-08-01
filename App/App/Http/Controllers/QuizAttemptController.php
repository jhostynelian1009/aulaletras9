<?php

namespace App\Http\Controllers;

use App\Enums\QuizAttemptStatus;
use App\Http\Requests\SubmitQuizRequest;
use App\Models\Activity;
use App\Models\QuizAttempt;
use App\Policies\QuizAttemptPolicy;
use App\Services\QuizGradingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizAttemptController extends Controller
{
    public function show(Activity $activity)
    {
        $user = Auth::user();

        if (! (new QuizAttemptPolicy)->start($user, $activity)) {
            abort(403, 'No está autorizado para iniciar este cuestionario.');
        }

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

        $activity->load(['questions' => function ($q) {
            $q->orderBy('position')->select(['id', 'activity_id', 'prompt', 'type', 'points', 'position']);
        }, 'questions.options' => function ($q) {
            $q->orderBy('position')->select(['id', 'question_id', 'text', 'position']);
        }]);

        return view('quizzes.attempt', compact('activity', 'attemptsCount'));
    }

    public function submit(SubmitQuizRequest $request, Activity $activity, QuizGradingService $gradingService): RedirectResponse
    {
        $user = Auth::user();

        if (! (new QuizAttemptPolicy)->start($user, $activity)) {
            abort(403, 'No está autorizado para enviar respuestas.');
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

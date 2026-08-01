<?php

namespace App\Services;

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\AssignmentSubmission;
use App\Models\Content;
use App\Models\ContentProgress;
use App\Models\QuizAttempt;
use App\Models\TeachingAssignment;

class AcademicProgressService
{
    public function getStudentGrades(int $studentId, int $parallelId): array
    {
        $assignments = TeachingAssignment::where('parallel_id', $parallelId)->pluck('id');

        $activities = Activity::whereHas('unit', function ($query) use ($assignments) {
            $query->whereIn('teaching_assignment_id', $assignments);
        })->with('unit')->get();

        $results = [];

        foreach ($activities as $activity) {
            if ($activity->type === ActivityType::QUIZ) {
                $bestAttempt = QuizAttempt::where('activity_id', $activity->id)
                    ->where('student_id', $studentId)
                    ->where('status', 'completed')
                    ->orderBy('score', 'desc')
                    ->first();

                if ($bestAttempt) {
                    $score = (float) $bestAttempt->score;
                    $maxScore = (float) $activity->max_score;
                    $percentage = round(($score / $maxScore) * 100, 2);

                    $results[] = [
                        'activity' => $activity->title,
                        'type' => 'Cuestionario',
                        'score' => $score,
                        'max_score' => $maxScore,
                        'percentage' => $percentage,
                        'status' => 'Completado',
                        'feedback' => null,
                        'date' => $bestAttempt->submitted_at ? $bestAttempt->submitted_at->format('d/m/Y H:i') : '-',
                    ];
                } else {
                    $results[] = [
                        'activity' => $activity->title,
                        'type' => 'Cuestionario',
                        'score' => null,
                        'max_score' => (float) $activity->max_score,
                        'percentage' => null,
                        'status' => 'Pendiente',
                        'feedback' => null,
                        'date' => '-',
                    ];
                }
            } else {
                $submission = AssignmentSubmission::where('activity_id', $activity->id)
                    ->where('student_id', $studentId)
                    ->first();

                if ($submission) {
                    $score = $submission->score !== null ? (float) $submission->score : null;
                    $maxScore = (float) $activity->max_score;
                    $percentage = $score !== null ? round(($score / $maxScore) * 100, 2) : null;

                    $results[] = [
                        'activity' => $activity->title,
                        'type' => 'Tarea',
                        'score' => $score,
                        'max_score' => $maxScore,
                        'percentage' => $percentage,
                        'status' => $submission->status->value === 'graded' ? 'Calificado' : 'Entregado (Pendiente)',
                        'feedback' => $submission->feedback,
                        'date' => $submission->submitted_at ? $submission->submitted_at->format('d/m/Y H:i') : '-',
                    ];
                } else {
                    $results[] = [
                        'activity' => $activity->title,
                        'type' => 'Tarea',
                        'score' => null,
                        'max_score' => (float) $activity->max_score,
                        'percentage' => null,
                        'status' => 'Sin Entregar',
                        'feedback' => null,
                        'date' => '-',
                    ];
                }
            }
        }

        return $results;
    }

    public function calculateParallelProgress(int $parallelId, int $studentId): array
    {
        $assignments = TeachingAssignment::where('parallel_id', $parallelId)->pluck('id');

        $totalContents = Content::whereHas('unit', function ($q) use ($assignments) {
            $q->whereIn('teaching_assignment_id', $assignments);
        })->count();

        if ($totalContents === 0) {
            return [
                'total' => 0,
                'completed' => 0,
                'progress_percentage' => 0,
            ];
        }

        $completedContents = ContentProgress::where('student_id', $studentId)
            ->whereHas('content.unit', function ($q) use ($assignments) {
                $q->whereIn('teaching_assignment_id', $assignments);
            })->count();

        $percentage = round(($completedContents / $totalContents) * 100, 2);

        return [
            'total' => $totalContents,
            'completed' => $completedContents,
            'progress_percentage' => $percentage,
        ];
    }
}

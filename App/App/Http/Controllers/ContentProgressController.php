<?php

namespace App\Http\Controllers;

use App\Enums\UnitStatus;
use App\Enums\UserRole;
use App\Models\Content;
use App\Models\ContentProgress;
use App\Models\Enrollment;
use App\Models\Parallel;
use App\Models\TeachingAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContentProgressController extends Controller
{
    public function toggle(Content $content): RedirectResponse
    {
        $user = Auth::user();

        if ($user->role !== UserRole::STUDENT) {
            abort(403, 'Solo los estudiantes pueden registrar su progreso de contenido.');
        }

        // Verify published unit and active enrollment
        $unit = $content->unit;
        if ($unit->status !== UnitStatus::PUBLISHED) {
            abort(403, 'No puede registrar progreso en unidades no publicadas.');
        }

        $isEnrolled = Enrollment::where('student_id', $user->id)
            ->where('parallel_id', $unit->teachingAssignment->parallel_id)
            ->where('status', 'active')
            ->exists();

        if (! $isEnrolled) {
            abort(403, 'No está matriculado activamente en este paralelo.');
        }

        $existing = ContentProgress::where('content_id', $content->id)
            ->where('student_id', $user->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $msg = 'Contenido marcado como no completado.';
        } else {
            ContentProgress::create([
                'content_id' => $content->id,
                'student_id' => $user->id,
                'completed_at' => now(),
            ]);
            $msg = 'Contenido marcado como completado.';
        }

        return back()->with('success', $msg);
    }

    public function calculateProgress(int $studentId, int $parallelId): float
    {
        $assignments = TeachingAssignment::where('parallel_id', $parallelId)->pluck('id');

        $publishedContentIds = Content::whereHas('unit', function ($query) use ($assignments) {
            $query->whereIn('teaching_assignment_id', $assignments)
                ->where('status', UnitStatus::PUBLISHED->value);
        })->pluck('id');

        $totalPublished = $publishedContentIds->count();

        if ($totalPublished === 0) {
            return 0.0;
        }

        $completedCount = ContentProgress::where('student_id', $studentId)
            ->whereIn('content_id', $publishedContentIds)
            ->count();

        return round(($completedCount / $totalPublished) * 100, 2);
    }

    public function index(Request $request, Parallel $parallel)
    {
        $user = Auth::user();

        if ($user->role === UserRole::STUDENT) {
            if ($user->id !== (int) $request->input('student_id', $user->id)) {
                abort(403, 'Únicamente puede consultar su propio progreso.');
            }
        } elseif ($user->role === UserRole::TEACHER) {
            $isAssigned = TeachingAssignment::where('teacher_id', $user->id)
                ->where('parallel_id', $parallel->id)
                ->exists();

            if (! $isAssigned) {
                abort(403, 'No tiene asignación docente en este paralelo.');
            }
        }

        $enrollments = Enrollment::with('student')
            ->where('parallel_id', $parallel->id)
            ->where('status', 'active')
            ->get();

        $studentsProgress = $enrollments->map(function ($e) use ($parallel) {
            return [
                'student' => $e->student,
                'percentage' => $this->calculateProgress($e->student_id, $parallel->id),
            ];
        });

        return view('progress.index', compact('parallel', 'studentsProgress'));
    }
}

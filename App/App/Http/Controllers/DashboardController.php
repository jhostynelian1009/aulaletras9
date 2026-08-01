<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\AssignmentSubmission;
use App\Models\Backup;
use App\Models\Enrollment;
use App\Models\Parallel;
use App\Models\QuizAttempt;
use App\Models\TeachingAssignment;
use App\Models\Unit;
use App\Models\User;
use App\Services\AcademicProgressService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(AcademicProgressService $academicProgressService)
    {
        $user = Auth::user();

        if ($user->role === UserRole::ADMIN) {
            $data = [
                'active_users' => User::where('active', true)->count(),
                'students_count' => User::where('role', UserRole::STUDENT)->count(),
                'teachers_count' => User::where('role', UserRole::TEACHER)->count(),
                'years_count' => AcademicYear::count(),
                'parallels_count' => Parallel::count(),
                'activities_count' => Activity::count(),
                'recent_backups' => Backup::orderBy('created_at', 'desc')->take(5)->get(),
            ];

            return view('dashboard.admin', compact('data'));
        }

        if ($user->role === UserRole::TEACHER) {
            $assignedParallelIds = TeachingAssignment::where('teacher_id', $user->id)->pluck('parallel_id');
            $unitIds = Unit::whereIn('teaching_assignment_id', function ($query) use ($user) {
                $query->select('id')->from('teaching_assignments')->where('teacher_id', $user->id);
            })->pluck('id');

            $assignedParallels = Parallel::whereIn('id', $assignedParallelIds)->with('course')->get();
            $activitiesCount = Activity::whereIn('unit_id', $unitIds)->count();

            $pendingSubmissions = AssignmentSubmission::whereIn('activity_id', function ($q) use ($unitIds) {
                $q->select('id')->from('activities')->whereIn('unit_id', $unitIds);
            })->where('status', 'submitted')->count();

            // Parallel average score
            $gradedSubmissionsAvg = AssignmentSubmission::whereIn('activity_id', function ($q) use ($unitIds) {
                $q->select('id')->from('activities')->whereIn('unit_id', $unitIds);
            })->whereNotNull('score')->avg('score');

            $quizAttemptsAvg = QuizAttempt::whereIn('activity_id', function ($q) use ($unitIds) {
                $q->select('id')->from('activities')->whereIn('unit_id', $unitIds);
            })->where('status', 'completed')->avg('score');

            $scores = collect([$gradedSubmissionsAvg, $quizAttemptsAvg])->filter();
            $teacherAverage = $scores->isNotEmpty() ? round($scores->avg(), 2) : 0.0;

            $data = [
                'assignedParallels' => $assignedParallels,
                'units_count' => $unitIds->count(),
                'activities_count' => $activitiesCount,
                'pending_submissions' => $pendingSubmissions,
                'teacher_average' => $teacherAverage,
            ];

            return view('dashboard.teacher', compact('data'));
        }

        if ($user->role === UserRole::STUDENT) {
            $enrollment = Enrollment::where('student_id', $user->id)->where('status', 'active')->first();
            $parallelId = $enrollment?->parallel_id;

            $progressData = $parallelId ? $academicProgressService->calculateParallelProgress($parallelId, $user->id) : ['progress_percentage' => 0];
            $grades = $parallelId ? $academicProgressService->getStudentGrades($user->id, $parallelId) : [];

            $now = now();
            $activeAnnouncements = Announcement::where(function ($q) use ($parallelId) {
                $q->whereNull('parallel_id')->orWhere('parallel_id', $parallelId);
            })->where(function ($q) use ($now) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', $now);
            })->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
            })->orderBy('created_at', 'desc')->take(5)->get();

            $pendingActivities = [];
            if ($parallelId) {
                $unitIds = Unit::whereIn('teaching_assignment_id', function ($q) use ($parallelId) {
                    $q->select('id')->from('teaching_assignments')->where('parallel_id', $parallelId);
                })->pluck('id');

                $pendingActivities = Activity::whereIn('unit_id', $unitIds)
                    ->where('status', 'published')
                    ->take(5)
                    ->get();
            }

            $data = [
                'progress_percentage' => $progressData['progress_percentage'] ?? 0,
                'grades' => array_slice($grades, 0, 5),
                'active_announcements' => $activeAnnouncements,
                'pending_activities' => $pendingActivities,
            ];

            return view('dashboard.student', compact('data'));
        }

        if ($user->role === UserRole::RECTOR) {
            $totalStudents = User::where('role', UserRole::STUDENT)->where('active', true)->count();
            $totalParallels = Parallel::count();
            $totalActivitiesCompleted = QuizAttempt::where('status', 'completed')->count() + AssignmentSubmission::where('status', 'graded')->count();

            $subAvg = AssignmentSubmission::whereNotNull('score')->avg('score');
            $quizAvg = QuizAttempt::where('status', 'completed')->avg('score');
            $scores = collect([$subAvg, $quizAvg])->filter();
            $institutionalAverage = $scores->isNotEmpty() ? round($scores->avg(), 2) : 0.0;

            $data = [
                'students_count' => $totalStudents,
                'parallels_count' => $totalParallels,
                'activities_completed' => $totalActivitiesCompleted,
                'institutional_average' => $institutionalAverage,
            ];

            return view('dashboard.rector', compact('data'));
        }

        return redirect()->route('login');
    }
}

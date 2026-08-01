<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Parallel;
use App\Models\TeachingAssignment;
use App\Models\User;

class ReportService
{
    public function __construct(protected AcademicProgressService $academicProgressService) {}

    public function generateReportData(User $user, array $filters = []): array
    {
        $yearId = $filters['academic_year_id'] ?? null;
        $courseId = $filters['course_id'] ?? null;
        $parallelId = $filters['parallel_id'] ?? null;
        $studentId = $filters['student_id'] ?? null;

        $years = AcademicYear::orderBy('starts_at', 'desc')->get();
        $courses = Course::orderBy('level')->get();

        if ($user->role === UserRole::STUDENT) {
            $studentEnrollment = Enrollment::where('student_id', $user->id)
                ->where('status', 'active')
                ->with('parallel.course', 'parallel.academicYear')
                ->first();

            if (! $studentEnrollment) {
                return [
                    'role' => 'student',
                    'grades' => [],
                    'average' => 0.0,
                    'years' => $years,
                    'courses' => $courses,
                    'parallels' => collect(),
                    'students' => collect(),
                ];
            }

            $grades = $this->academicProgressService->getStudentGrades($user->id, $studentEnrollment->parallel_id);
            $gradedScores = collect($grades)->whereNotNull('score');
            $average = $gradedScores->isNotEmpty() ? round($gradedScores->avg('score'), 2) : 0.0;

            return [
                'role' => 'student',
                'grades' => $grades,
                'average' => $average,
                'student' => $user,
                'enrollment' => $studentEnrollment,
                'years' => $years,
                'courses' => $courses,
                'parallels' => collect([$studentEnrollment->parallel]),
                'students' => collect([$user]),
            ];
        }

        // Teacher, Admin or Rector
        $queryParallels = Parallel::with(['course', 'academicYear']);

        if ($user->role === UserRole::TEACHER) {
            $assignedParallelIds = TeachingAssignment::where('teacher_id', $user->id)->pluck('parallel_id');
            $queryParallels->whereIn('id', $assignedParallelIds);
        }

        if ($yearId) {
            $queryParallels->where('academic_year_id', $yearId);
        }
        if ($courseId) {
            $queryParallels->where('course_id', $courseId);
        }
        if ($parallelId) {
            $queryParallels->where('id', $parallelId);
        }

        $parallels = $queryParallels->get();
        $selectedParallel = $parallels->firstWhere('id', $parallelId) ?: $parallels->first();

        $studentsReport = [];
        $overallSum = 0.0;
        $overallCount = 0;

        if ($selectedParallel) {
            $enrollmentsQuery = Enrollment::with('student')
                ->where('parallel_id', $selectedParallel->id)
                ->where('status', 'active');

            if ($studentId) {
                $enrollmentsQuery->where('student_id', $studentId);
            }

            $enrollments = $enrollmentsQuery->get();

            foreach ($enrollments as $e) {
                $grades = $this->academicProgressService->getStudentGrades($e->student_id, $selectedParallel->id);
                $graded = collect($grades)->whereNotNull('score');
                $avg = $graded->isNotEmpty() ? round($graded->avg('score'), 2) : 0.0;

                if ($graded->isNotEmpty()) {
                    $overallSum += $graded->avg('score');
                    $overallCount++;
                }

                $studentsReport[] = [
                    'student' => $e->student,
                    'grades' => $grades,
                    'average' => $avg,
                ];
            }
        }

        $institutionalAverage = $overallCount > 0 ? round($overallSum / $overallCount, 2) : 0.0;

        return [
            'role' => $user->role->value,
            'years' => $years,
            'courses' => $courses,
            'parallels' => $parallels,
            'selectedParallel' => $selectedParallel,
            'studentsReport' => $studentsReport,
            'institutionalAverage' => $institutionalAverage,
        ];
    }
}

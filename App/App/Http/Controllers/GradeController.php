<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Enrollment;
use App\Models\TeachingAssignment;
use App\Services\AcademicProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function index(Request $request, AcademicProgressService $progressService)
    {
        $user = Auth::user();

        if ($user->role === UserRole::STUDENT) {
            $enrollment = Enrollment::where('student_id', $user->id)
                ->where('status', 'active')
                ->with('parallel.academicYear', 'parallel.course')
                ->first();

            if (! $enrollment) {
                return view('grades.index', [
                    'user' => $user,
                    'enrollment' => null,
                    'grades' => [],
                ]);
            }

            $grades = $progressService->getStudentGrades($user->id, $enrollment->parallel_id);

            return view('grades.index', compact('user', 'enrollment', 'grades'));
        }

        if ($user->role === UserRole::TEACHER) {
            $assignments = TeachingAssignment::where('teacher_id', $user->id)
                ->with(['parallel.course', 'subject', 'parallel.enrollments.student'])
                ->get();

            $selectedAssignmentId = $request->input('assignment_id', $assignments->first()?->id);
            $selectedAssignment = $assignments->firstWhere('id', $selectedAssignmentId);

            $studentsGrades = [];
            if ($selectedAssignment) {
                foreach ($selectedAssignment->parallel->enrollments as $e) {
                    $studentsGrades[] = [
                        'student' => $e->student,
                        'grades' => $progressService->getStudentGrades($e->student_id, $selectedAssignment->parallel_id),
                    ];
                }
            }

            return view('grades.index', compact('user', 'assignments', 'selectedAssignment', 'studentsGrades'));
        }

        // Admin & Rector
        $assignments = TeachingAssignment::with(['parallel.course', 'parallel.academicYear', 'subject', 'teacher', 'parallel.enrollments.student'])->get();
        $selectedAssignmentId = $request->input('assignment_id', $assignments->first()?->id);
        $selectedAssignment = $assignments->firstWhere('id', $selectedAssignmentId);

        $studentsGrades = [];
        if ($selectedAssignment) {
            foreach ($selectedAssignment->parallel->enrollments as $e) {
                $studentsGrades[] = [
                    'student' => $e->student,
                    'grades' => $progressService->getStudentGrades($e->student_id, $selectedAssignment->parallel_id),
                ];
            }
        }

        return view('grades.index', compact('user', 'assignments', 'selectedAssignment', 'studentsGrades'));
    }
}

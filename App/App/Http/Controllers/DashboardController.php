<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Parallel;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $activeYear = AcademicYear::where('active', true)->first();

        $stats = [
            'users_count' => User::count(),
            'students_count' => User::where('role', 'student')->count(),
            'teachers_count' => User::where('role', 'teacher')->count(),
            'courses_count' => Course::count(),
            'parallels_count' => Parallel::count(),
            'active_year' => $activeYear ? $activeYear->name : 'Sin año activo',
        ];

        $userEnrollments = collect();
        $userAssignments = collect();

        if ($user->role->value === 'student') {
            $userEnrollments = Enrollment::with(['parallel.course', 'parallel.academicYear'])
                ->where('student_id', $user->id)
                ->get();
        } elseif ($user->role->value === 'teacher') {
            $userAssignments = TeachingAssignment::with(['parallel.course', 'subject'])
                ->where('teacher_id', $user->id)
                ->get();
        }

        return view('dashboard', compact('user', 'stats', 'userEnrollments', 'userAssignments'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Enums\EnrollmentStatus;
use App\Enums\UserRole;
use App\Models\Enrollment;
use App\Models\Parallel;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'parallel.academicYear', 'parallel.course'])
            ->paginate(15);

        $students = User::where('role', UserRole::STUDENT->value)->where('active', true)->orderBy('name')->get();
        $parallels = Parallel::where('active', true)->with(['academicYear', 'course'])->orderBy('name')->get();

        return view('academic.enrollments.index', compact('enrollments', 'students', 'parallels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', UserRole::STUDENT->value)->where('active', true);
                }),
            ],
            'parallel_id' => [
                'required',
                'exists:parallels,id',
                Rule::unique('enrollments')->where(function ($query) use ($request) {
                    return $query->where('student_id', $request->input('student_id'));
                }),
            ],
            'status' => ['required', Rule::enum(EnrollmentStatus::class)],
        ]);

        DB::transaction(function () use ($validated) {
            Enrollment::create([
                'student_id' => $validated['student_id'],
                'parallel_id' => $validated['parallel_id'],
                'status' => $validated['status'],
                'enrolled_at' => now(),
            ]);
        });

        return redirect()->route('enrollments.index')->with('success', 'Matrícula registrada correctamente.');
    }

    public function updateStatus(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(EnrollmentStatus::class)],
        ]);

        DB::transaction(function () use ($enrollment, $validated) {
            $enrollment->update([
                'status' => $validated['status'],
            ]);
        });

        return back()->with('success', 'Estado de matrícula actualizado correctamente.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Parallel;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeachingAssignmentController extends Controller
{
    public function index()
    {
        $assignments = TeachingAssignment::with(['teacher', 'parallel.academicYear', 'parallel.course', 'subject'])
            ->paginate(15);

        $teachers = User::where('role', UserRole::TEACHER->value)->where('active', true)->orderBy('name')->get();
        $parallels = Parallel::where('active', true)->with(['academicYear', 'course'])->orderBy('name')->get();
        $subjects = Subject::where('active', true)->orderBy('name')->get();

        return view('academic.assignments.index', compact('assignments', 'teachers', 'parallels', 'subjects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_id' => [
                'required',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', UserRole::TEACHER->value)->where('active', true);
                }),
            ],
            'parallel_id' => ['required', 'exists:parallels,id'],
            'subject_id' => [
                'required',
                'exists:subjects,id',
                Rule::unique('teaching_assignments')->where(function ($query) use ($request) {
                    return $query->where('teacher_id', $request->input('teacher_id'))
                        ->where('parallel_id', $request->input('parallel_id'));
                }),
            ],
        ]);

        TeachingAssignment::create($validated);

        return redirect()->route('teaching-assignments.index')->with('success', 'Asignación docente registrada correctamente.');
    }

    public function destroy(TeachingAssignment $teachingAssignment): RedirectResponse
    {
        $teachingAssignment->delete();

        return redirect()->route('teaching-assignments.index')->with('success', 'Asignación docente eliminada correctamente.');
    }
}

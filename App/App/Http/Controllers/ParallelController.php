<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Parallel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParallelController extends Controller
{
    public function index()
    {
        $parallels = Parallel::with(['academicYear', 'course'])
            ->withCount(['enrollments', 'teachingAssignments'])
            ->orderBy('name')
            ->paginate(10);

        $academicYears = AcademicYear::where('active', true)->orderBy('name')->get();
        $courses = Course::where('active', true)->orderBy('name')->get();

        return view('academic.parallels.index', compact('parallels', 'academicYears', 'courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('parallels')->where(function ($query) use ($request) {
                    return $query->where('academic_year_id', $request->input('academic_year_id'))
                        ->where('course_id', $request->input('course_id'));
                }),
            ],
            'active' => ['boolean'],
        ]);

        $validated['active'] = $request->boolean('active', true);

        Parallel::create($validated);

        return redirect()->route('parallels.index')->with('success', 'Paralelo creado correctamente.');
    }

    public function update(Request $request, Parallel $parallel): RedirectResponse
    {
        $validated = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('parallels')->where(function ($query) use ($request) {
                    return $query->where('academic_year_id', $request->input('academic_year_id'))
                        ->where('course_id', $request->input('course_id'));
                })->ignore($parallel->id),
            ],
            'active' => ['boolean'],
        ]);

        $validated['active'] = $request->boolean('active');

        $parallel->update($validated);

        return redirect()->route('parallels.index')->with('success', 'Paralelo actualizado correctamente.');
    }

    public function toggleActive(Parallel $parallel): RedirectResponse
    {
        $parallel->update(['active' => ! $parallel->active]);

        return back()->with('success', 'Estado de paralelo actualizado correctamente.');
    }
}

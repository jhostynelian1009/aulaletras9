<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::withCount('parallels')->orderBy('name')->paginate(10);

        return view('academic.courses.index', compact('courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:courses,name'],
            'level' => ['required', 'string', 'max:50'],
            'active' => ['boolean'],
        ]);

        $validated['active'] = $request->boolean('active', true);

        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'Curso creado correctamente.');
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:courses,name,'.$course->id],
            'level' => ['required', 'string', 'max:50'],
            'active' => ['boolean'],
        ]);

        $validated['active'] = $request->boolean('active');

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Curso actualizado correctamente.');
    }

    public function toggleActive(Course $course): RedirectResponse
    {
        $course->update(['active' => ! $course->active]);

        return back()->with('success', 'Estado de curso actualizado correctamente.');
    }
}

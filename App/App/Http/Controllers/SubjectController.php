<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::withCount('teachingAssignments')->orderBy('name')->paginate(10);

        return view('academic.subjects.index', compact('subjects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:subjects,name'],
            'active' => ['boolean'],
        ]);

        $validated['active'] = $request->boolean('active', true);

        Subject::create($validated);

        return redirect()->route('subjects.index')->with('success', 'Asignatura creada correctamente.');
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:subjects,name,'.$subject->id],
            'active' => ['boolean'],
        ]);

        $validated['active'] = $request->boolean('active');

        $subject->update($validated);

        return redirect()->route('subjects.index')->with('success', 'Asignatura actualizada correctamente.');
    }

    public function toggleActive(Subject $subject): RedirectResponse
    {
        $subject->update(['active' => ! $subject->active]);

        return back()->with('success', 'Estado de asignatura actualizado correctamente.');
    }
}

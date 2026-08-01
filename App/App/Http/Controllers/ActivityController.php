<?php

namespace App\Http\Controllers;

use App\Enums\ActivityStatus;
use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    public function index(Unit $unit)
    {
        Gate::authorize('view', $unit);

        $activities = Activity::where('unit_id', $unit->id)
            ->withCount(['questions', 'submissions', 'quizAttempts'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('activities.index', compact('unit', 'activities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $unit = Unit::findOrFail($request->input('unit_id'));

        Gate::authorize('create', [Activity::class, $unit->teachingAssignment->teacher_id]);

        $validated = $request->validate([
            'unit_id' => ['required', 'exists:units,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', Rule::enum(ActivityType::class)],
            'max_score' => ['required', 'numeric', 'gt:0'],
            'opens_at' => ['nullable', 'date'],
            'due_at' => ['nullable', 'date', 'after_or_equal:opens_at'],
            'attempts_allowed' => ['required', 'integer', 'min:1'],
            'allow_late_submissions' => ['boolean'],
            'status' => ['required', Rule::enum(ActivityStatus::class)],
        ]);

        $validated['allow_late_submissions'] = $request->boolean('allow_late_submissions');

        Activity::create($validated);

        return back()->with('success', 'Actividad registrada correctamente.');
    }

    public function show(Activity $activity)
    {
        Gate::authorize('view', $activity);

        $activity->load(['questions.options', 'unit.teachingAssignment']);

        return view('activities.show', compact('activity'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        Gate::authorize('update', $activity);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', Rule::enum(ActivityType::class)],
            'max_score' => ['required', 'numeric', 'gt:0'],
            'opens_at' => ['nullable', 'date'],
            'due_at' => ['nullable', 'date', 'after_or_equal:opens_at'],
            'attempts_allowed' => ['required', 'integer', 'min:1'],
            'allow_late_submissions' => ['boolean'],
            'status' => ['required', Rule::enum(ActivityStatus::class)],
        ]);

        $validated['allow_late_submissions'] = $request->boolean('allow_late_submissions');

        $activity->update($validated);

        return back()->with('success', 'Actividad actualizada correctamente.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        Gate::authorize('delete', $activity);

        if ($activity->submissions()->count() > 0 || $activity->quizAttempts()->count() > 0) {
            return back()->withErrors(['error' => 'No es posible eliminar una actividad que posee intentos o entregas registradas.']);
        }

        $activity->delete();

        return back()->with('success', 'Actividad eliminada correctamente.');
    }
}

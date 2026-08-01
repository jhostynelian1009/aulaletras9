<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\UpdateActivityRequest;
use App\Models\Activity;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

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

    public function store(StoreActivityRequest $request): RedirectResponse
    {
        $unit = Unit::findOrFail($request->input('unit_id'));

        Gate::authorize('create', [Activity::class, $unit->teachingAssignment->teacher_id]);

        $validated = $request->validated();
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

    public function update(UpdateActivityRequest $request, Activity $activity): RedirectResponse
    {
        Gate::authorize('update', $activity);

        $validated = $request->validated();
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

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUnitRequest;
use App\Http\Requests\UpdateUnitRequest;
use App\Models\TeachingAssignment;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class UnitController extends Controller
{
    public function index(TeachingAssignment $assignment)
    {
        Gate::authorize('viewAny', Unit::class);

        $units = Unit::where('teaching_assignment_id', $assignment->id)
            ->withCount(['contents', 'activities'])
            ->orderBy('position')
            ->get();

        return view('units.index', compact('assignment', 'units'));
    }

    public function store(StoreUnitRequest $request): RedirectResponse
    {
        $assignment = TeachingAssignment::findOrFail($request->input('teaching_assignment_id'));

        Gate::authorize('create', [Unit::class, $assignment->teacher_id]);

        Unit::create($request->validated());

        return back()->with('success', 'Unidad pedagógica creada correctamente.');
    }

    public function show(Unit $unit)
    {
        Gate::authorize('view', $unit);

        $unit->load(['contents' => function ($q) {
            $q->orderBy('position');
        }, 'activities', 'teachingAssignment.subject', 'teachingAssignment.parallel.course']);

        return view('units.show', compact('unit'));
    }

    public function update(UpdateUnitRequest $request, Unit $unit): RedirectResponse
    {
        Gate::authorize('update', $unit);

        $unit->update($request->validated());

        return back()->with('success', 'Unidad pedagógica actualizada correctamente.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        Gate::authorize('delete', $unit);

        if ($unit->contents()->count() > 0 || $unit->activities()->count() > 0) {
            return back()->withErrors(['error' => 'No se puede eliminar la unidad porque contiene contenidos o actividades registradas.']);
        }

        $unit->delete();

        return back()->with('success', 'Unidad eliminada correctamente.');
    }
}

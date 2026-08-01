<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::withCount('parallels')->orderBy('name', 'desc')->paginate(10);

        return view('academic.years.index', compact('years'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:academic_years,name'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'active' => ['boolean'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $isActive = $request->boolean('active');

            if ($isActive) {
                AcademicYear::query()->update(['active' => false]);
            }

            AcademicYear::create([
                'name' => $validated['name'],
                'starts_at' => $validated['starts_at'],
                'ends_at' => $validated['ends_at'],
                'active' => $isActive,
            ]);
        });

        return redirect()->route('academic-years.index')->with('success', 'Año lectivo registrado correctamente.');
    }

    public function update(Request $request, AcademicYear $academicYear): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:academic_years,name,'.$academicYear->id],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'active' => ['boolean'],
        ]);

        DB::transaction(function () use ($academicYear, $validated, $request) {
            $isActive = $request->boolean('active');

            if ($isActive) {
                AcademicYear::where('id', '!=', $academicYear->id)->update(['active' => false]);
            }

            $academicYear->update([
                'name' => $validated['name'],
                'starts_at' => $validated['starts_at'],
                'ends_at' => $validated['ends_at'],
                'active' => $isActive,
            ]);
        });

        return redirect()->route('academic-years.index')->with('success', 'Año lectivo actualizado correctamente.');
    }

    public function toggleActive(AcademicYear $academicYear): RedirectResponse
    {
        DB::transaction(function () use ($academicYear) {
            if (! $academicYear->active) {
                AcademicYear::query()->update(['active' => false]);
                $academicYear->update(['active' => true]);
            } else {
                $academicYear->update(['active' => false]);
            }
        });

        return back()->with('success', 'Estado del año lectivo actualizado correctamente.');
    }
}

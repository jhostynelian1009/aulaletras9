<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\StoreAnnouncementRequest;
use App\Models\Announcement;
use App\Models\Enrollment;
use App\Models\Parallel;
use App\Models\TeachingAssignment;
use App\Policies\AnnouncementPolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AnnouncementController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $now = now();

        $query = Announcement::with(['author', 'parallel.course'])->orderBy('created_at', 'desc');

        if ($user->role === UserRole::STUDENT) {
            $enrolledParallelIds = Enrollment::where('student_id', $user->id)
                ->where('status', 'active')
                ->pluck('parallel_id');

            $query->where(function ($q) use ($enrolledParallelIds) {
                $q->whereNull('parallel_id')
                    ->orWhereIn('parallel_id', $enrolledParallelIds);
            })->where(function ($q) use ($now) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', $now);
            })->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
            });
        } elseif ($user->role === UserRole::TEACHER) {
            $assignedParallelIds = TeachingAssignment::where('teacher_id', $user->id)->pluck('parallel_id');
            $query->where(function ($q) use ($assignedParallelIds) {
                $q->whereNull('parallel_id')
                    ->orWhereIn('parallel_id', $assignedParallelIds);
            });
        }

        $announcements = $query->paginate(10);
        $parallels = Parallel::with('course')->get();

        return view('announcements.index', compact('announcements', 'parallels'));
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $parallelId = $request->input('parallel_id') ? (int) $request->input('parallel_id') : null;

        if (! (new AnnouncementPolicy)->create($user, $parallelId)) {
            abort(403, 'No tiene autorización para publicar este anuncio en la audiencia seleccionada.');
        }

        $data = $request->validated();
        $data['author_id'] = $user->id;
        $data['published_at'] = $data['published_at'] ?? now();

        Announcement::create($data);

        return back()->with('success', 'Anuncio publicado exitosamente.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        Gate::authorize('delete', $announcement);

        $announcement->delete();

        return back()->with('success', 'Anuncio eliminado correctamente.');
    }
}

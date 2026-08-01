<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreForumPostRequest;
use App\Http\Requests\StoreForumRequest;
use App\Models\Forum;
use App\Models\ForumPost;
use App\Models\Unit;
use App\Policies\ForumPolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ForumController extends Controller
{
    public function index(Unit $unit)
    {
        Gate::authorize('view', $unit);

        $forums = Forum::where('unit_id', $unit->id)
            ->withCount('posts')
            ->with('creator')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('forums.index', compact('unit', 'forums'));
    }

    public function store(StoreForumRequest $request): RedirectResponse
    {
        $unit = Unit::findOrFail($request->input('unit_id'));
        $user = Auth::user();

        if (! (new ForumPolicy)->create($user, $unit->teachingAssignment->teacher_id)) {
            abort(403, 'Solo el docente asignado puede crear foros en esta unidad.');
        }

        $validated = $request->validated();
        $validated['created_by'] = $user->id;
        $validated['locked'] = $request->boolean('locked');

        Forum::create($validated);

        return back()->with('success', 'Foro de discusión creado exitosamente.');
    }

    public function show(Forum $forum)
    {
        if (! (new ForumPolicy)->view(Auth::user(), $forum)) {
            abort(403, 'No tiene acceso a este foro de discusión.');
        }

        $forum->load(['posts' => function ($q) {
            $q->whereNull('parent_id')->with(['user', 'replies.user'])->orderBy('created_at', 'asc');
        }, 'unit.teachingAssignment']);

        return view('forums.show', compact('forum'));
    }

    public function toggleLock(Forum $forum): RedirectResponse
    {
        if (! (new ForumPolicy)->manage(Auth::user(), $forum)) {
            abort(403, 'Solo el docente asignado puede bloquear o desbloquear el foro.');
        }

        $forum->update(['locked' => ! $forum->locked]);

        $statusStr = $forum->locked ? 'bloqueado' : 'desbloqueado';

        return back()->with('success', "El foro ha sido {$statusStr}.");
    }

    public function storePost(StoreForumPostRequest $request, Forum $forum): RedirectResponse
    {
        $user = Auth::user();

        if (! (new ForumPolicy)->post($user, $forum)) {
            abort(403, 'El foro está cerrado o no tiene permisos para participar en este foro.');
        }

        $parentId = $request->input('parent_id');
        if ($parentId) {
            $parentPost = ForumPost::findOrFail($parentId);
            if ($parentPost->forum_id !== $forum->id) {
                return back()->withErrors(['parent_id' => 'La respuesta debe pertenecer al mismo foro de discusión.']);
            }
        }

        ForumPost::create([
            'forum_id' => $forum->id,
            'user_id' => $user->id,
            'parent_id' => $parentId,
            'body' => $request->input('body'),
        ]);

        return back()->with('success', 'Publicación agregada al foro.');
    }
}

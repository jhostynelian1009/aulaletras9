<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', User::class);

        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('institutional_code', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        Gate::authorize('create', User::class);

        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $validated = $request->validate([
            'institutional_code' => ['required', 'string', 'max:50', 'unique:users,institutional_code'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => ['required', 'string', 'min:8'],
            'active' => ['boolean'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['active'] = $request->boolean('active', true);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $user)
    {
        Gate::authorize('update', $user);

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $validated = $request->validate([
            'institutional_code' => ['required', 'string', 'max:50', 'unique:users,institutional_code,'.$user->id],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', Rule::enum(UserRole::class)],
            'active' => ['boolean'],
        ]);

        // Prevent deactivating sole active admin via update form
        if ($user->role === UserRole::ADMIN && $user->active && ! $request->boolean('active')) {
            $activeAdminCount = User::where('role', UserRole::ADMIN->value)
                ->where('active', true)
                ->count();

            if ($activeAdminCount <= 1) {
                return back()->withErrors(['active' => 'No es posible desactivar al único administrador activo del sistema.']);
            }
        }

        $validated['active'] = $request->boolean('active');

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        Gate::authorize('deactivate', $user);

        if ($user->active) {
            if (! Gate::allows('deactivate', $user)) {
                return back()->withErrors(['error' => 'No es posible desactivar al único administrador activo del sistema.']);
            }
            $user->update(['active' => false]);
            $msg = 'Usuario desactivado correctamente.';
        } else {
            $user->update(['active' => true]);
            $msg = 'Usuario activado correctamente.';
        }

        return back()->with('success', $msg);
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Contraseña restablecida correctamente.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Commencez avec une requête de base
        $query = User::query();

        // Gestion de la recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        // Filtre par rôle
        if ($request->has('role') && !empty($request->role)) {
            $query->where('role', $request->role);
        }

        // Filtre par statut
        if ($request->has('status') && !empty($request->status)) {
            $isActive = $request->status === 'active';
            $query->where('is_active', $isActive);
        }

        // Exécutez la requête avec pagination
        $users = $query->paginate(10); // 10 éléments par page

        // Calcul des statistiques (peut être optimisé selon vos besoins)
        $totalUsers = User::count();
        $newUsers = User::whereMonth('created_at', now()->month)->count();
        $managerCount = User::where('role', 'manager')->count();
        $juniorCount = User::where('role', 'testeur_junior')->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'newUsers',
            'managerCount',
            'juniorCount'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'manager', 'testeur_junior'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['boolean']
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->password = Hash::make($validated['password']);
        $user->is_active = $request->has('is_active') ? true : false;

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'manager', 'testeur_junior'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['boolean']
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->is_active = $request->has('is_active') ? true : false;

        // Mettre à jour le mot de passe seulement s'il est fourni
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Empêcher la suppression de l'utilisateur connecté
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Empêcher la suppression du dernier admin
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Impossible de supprimer le dernier administrateur.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Toggle user active status
     */
    public function toggleStatus(string $id)
    {
        $user = User::findOrFail($id);
        // Empêcher la désactivation de l'utilisateur connecté
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Vous ne pouvez pas modifier le statut de votre propre compte.');
        }
        $user->is_active = !$user->is_active;
        $user->save();
        $status = $user->is_active ? 'activé' : 'désactivé';

        return redirect()->route('admin.users.index')
            ->with('success', "Utilisateur {$status} avec succès.");
    }
}

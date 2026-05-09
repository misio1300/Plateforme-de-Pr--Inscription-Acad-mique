<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Etablissement;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminAccountController extends Controller
{
    public function index()
    {
        $admins = User::with('etablissement')->where('role', 'ADMIN')->get();

        $etablissements = Etablissement::all(['id', 'code', 'nom']);

        return Inertia::render('SuperAdmin/Admins/Index', [
            'admins' => $admins,
            'etablissements' => $etablissements
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', Rules\Password::defaults()],
            'etablissement_id' => 'required|exists:etablissements,id|unique:users,etablissement_id',
        ]);

        User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'ADMIN',
            'etablissement_id' => $request->etablissement_id,
        ]);

        return back()->with('success', "Admin ajouté avec succès.");
    }

    public function update(Request $request, User $admin)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => "required|string|email|max:255|unique:users,email,{$admin->id}",
            'password' => ['nullable', Rules\Password::defaults()],
        ]);

        $admin->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $admin->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', "Admin mis à jour avec succès.");
    }

    public function destroy(User $admin)
    {
        $admin->delete();
        return back()->with('success', "Admin supprimé avec succès.");;
    }
}

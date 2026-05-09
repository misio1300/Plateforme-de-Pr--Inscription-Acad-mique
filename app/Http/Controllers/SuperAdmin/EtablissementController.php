<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Etablissement;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EtablissementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('SuperAdmin/Etablissements/Index', [
            'etablissements' => Etablissement::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|unique:etablissements',
            'code' => 'required|string|unique:etablissements',
            'logo' => 'nullable|string', //a traiter l'upload réel
        ]);

        Etablissement::create($validated);

        return back()->with('success', 'Établissement crée avec succés.');
    }

    public function show(Etablissement $etablissement)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Etablissement $etablissement)
    {
        //
    }
    public function update(Request $request, Etablissement $etablissement)
    {
        $validated = $request->validate([
            'nom' => "required|string|unique:etablissements,nom,{$etablissement->id}",
            'code' => "required|string|unique:etablissements,code,{$etablissement->id}",
            'logo' => 'nullable|string',
        ]);

        $etablissement->update($validated);
        return back()->with('success', "Etablissement modifié avec succès.");
    }

    public function toggleStatus(Etablissement $etablissement)
    {
        $etablissement->update([
            'est_actif' => !$etablissement->est_actif
        ]);
        return back()->with('success', "Statut modifié avec succès.");
    }

    public function destroy(Etablissement $etablissement)
    {
        $etablissement->delete();
        return back()->with('success', "Etablissement supprimé avec succès.");
    }
}

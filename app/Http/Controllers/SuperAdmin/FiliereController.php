<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Etablissement;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FiliereController extends Controller
{
    public function index(Etablissement $etablissement)
    {
        return Inertia::render('SuperAdmin/Filieres/Index',[
            'etablissement' => $etablissement,
            'filieres' => $etablissement->filieres()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(Request $request, Etablissement $etablissement)
    {
        $validated = $request->validate([
            'nom' => 'required|string',
        ]);
        $etablissement->filieres()->create($validated);
        return back();
    }

    public function toggleStatus(Filiere $filiere)
    {
        $filiere->update([
            'est_actif' => !$filiere->est_actif
        ]);
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Filiere $filiere)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Filiere $filiere)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Filiere $filiere)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $filiere->update($validated);
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Filiere $filiere)
    {
        $filiere->delete();
        return back();
    }
}

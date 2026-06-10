<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SessionAcademique;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class SuperAdminController extends Controller
{
    public function sessionIndex()
    {
        $anneeActuelle = now()->year;
        $nomSession = "Année {$anneeActuelle}/" . ($anneeActuelle + 1);

        $session = SessionAcademique::where('nom', $nomSession)->first()
            ?? SessionAcademique::latest('id')->first();

        return Inertia::render('SuperAdmin/GererSession', [
            'session' => $session
        ]);
    }

    public function sessionUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after:date_debut',
        ], [
            'date_fin.after' => 'La date de fermeture doit être postérieure à la date d\'ouverture.',
        ]);

        try {
            $session = SessionAcademique::findOrFail($id);

            $session->update([
                'date_debut' => Carbon::parse($validated['date_debut']),
                'date_fin'   => Carbon::parse($validated['date_fin']),
            ]);

            return redirect()->route('superadmin.session.index')
                ->with('success', 'Le calendrier de la session a été mis à jour avec succès.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return back()->withErrors(['session' => 'Session introuvable.']);
        }
    }
}

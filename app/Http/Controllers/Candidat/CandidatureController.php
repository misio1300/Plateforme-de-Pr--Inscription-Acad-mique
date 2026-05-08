<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\Etablissement;
use App\Enums\CandidatureStatut;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->load(['candidature.filiere.etablissement', 'candidature.documents']);

        if (!$user->candidature) {
            return Inertia::render('Candidat/Dashboard', [
                'mode' => 'SELECTION',
                'etablissements' => Etablissement::where('est_actif', true)
                    ->with(['filieres' => fn($q) => $q->where('est_actif', true)])
                    ->get()
            ]);
        }

        return Inertia::render('Candidat/Dashboard', [
            'mode' => 'TRACKING',
            'candidature' => $user->candidature,
            //filiere et etab et docs
            'programme' => [
                'S1' => ['Intro à l\'informatique', 'Maths I', 'Physique'],
                'S2' => ['Algorithmique', 'Langues', 'Electricité']
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'code_massar' => 'required|string|size:10',
            'cin' => 'required|string|max:15',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string',
            'nationalite' => 'required|string',    
            'sexe' => 'required|in:M,F',           
            'ville_residence' => 'required|string',
            'annee_bac' => 'required|integer|min:2020|max:' . date('Y'),
            'serie_bac' => 'required|string',
            'moyenne_bac' => 'required|numeric|between:10,20',
            'telephone' => 'required|string',

            'doc_cin' => 'required|file|mimes:pdf,jpg,png|max:2048',
            'doc_bac' => 'required|file|mimes:pdf,jpg,png|max:2048',
            'doc_releve' => 'required|file|mimes:pdf,jpg,png|max:2048',
        ]);

        $candidature = Candidature::create(array_merge($validated, [
            'user_id' => Auth::id(),
            'statut' => CandidatureStatut::SOUMIS,
            'date_soumission' => now(),
        ]));

        $this->uploadDocument($candidature, $request->file('doc_cin'), 'CIN');
        $this->uploadDocument($candidature, $request->file('doc_bac'), 'BAC');
        $this->uploadDocument($candidature, $request->file('doc_releve'), 'RELEVE_NOTES');

        return redirect()->route('candidat.dashboard')->with('success', 'Votre candidature a été soumise avec succès !');
    }

    private function uploadDocument($candidature, $file, $type)
    {
        $path = $file->store("candidatures/{$candidature->id}", 'public');
        $candidature->documents()->create([
            'type' => $type,
            'chemin_fichier' => $path
        ]);
    }

    public function destroy(Candidature $candidature)
    {

        if ($candidature->user_id !== Auth::id()) abort(403);

        if (in_array($candidature->statut, [CandidatureStatut::BROUILLON, CandidatureStatut::SOUMIS])) {
            $candidature->delete();
            return back()->with('success', 'Candidature annulée. Vous pouvez choisir une autre filière.');
        }

        return back()->with('error', 'Impossible d\'annuler une candidature en cours de traitement.');
    }
}

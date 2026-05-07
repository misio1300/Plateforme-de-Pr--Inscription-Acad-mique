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
        // Aqui validaremos e salvaremos os dados + documentos
        // Faremos isso no próximo passo detalhado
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

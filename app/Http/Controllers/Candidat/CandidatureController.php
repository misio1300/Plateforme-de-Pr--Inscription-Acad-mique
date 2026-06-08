<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use App\Models\Etablissement;
use App\Models\Candidature;
use App\Models\Filiere;
use Illuminate\Http\Request;
use App\Enums\CandidatureStatut;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class CandidatureController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $sessionActive = $request->active_session;

        /** @var \App\Models\User $user */
        $candidature = $user->candidature()
            ->latest()
            ->with(['filiere.etablissement', 'documents'])
            ->first();

        if ($candidature) {
            return Inertia::render('Candidat/Dashboard', [
                'mode' => 'TRACKING',
                'candidature' => $candidature,
                //'programme' => $candidature->filiere->programme,
                'sessionOuverte' => (bool) $sessionActive,
            ]);
        }

        if (!$sessionActive) {
            return Inertia::render('Candidat/Dashboard', [
                'mode' => 'CLOSED',
                'infoSession' => \App\Models\SessionAcademique::latest()->first(),
            ]);
        }

        $candidatureAnnulee = $user->candidature()
            ->onlyTrashed()
            ->where('session_academique_id', $sessionActive->id)
            ->exists();

        if ($candidatureAnnulee) {
            return Inertia::render('Candidat/Dashboard', [
                'mode' => 'CANCELED',
                'message' => 'Vous avez annulé votre candidature pour la session en cours. Vous ne pouvez plus soumettre de nouvelle demande.'
            ]);
        }

        $etablissements = Etablissement::with(['filieres' => function ($query) {
            $query->where('est_actif', true);
        }])->where('est_actif', true)->get();

        return Inertia::render('Candidat/Dashboard', [
            'mode' => 'SELECTION',
            'etablissements' => $etablissements,
        ]);
    }


    public function store(Request $request)
    {
        if (!$request->active_session) {
            return back()->with('error', 'Les inscriptions sont actuellement fermées.');
        }

        $user = Auth::user();
        /** @var \App\Models\User $user */
        $hasCandidature = $user->candidature()
            ->withTrashed()
            ->where('session_academique_id', $request->active_session->id)
            ->exists();

        if ($hasCandidature) {
            return back()->with('error', 'Vous avez déjà soumis (ou annulé) une candidature pour cette session.');
        }

        $validated = $request->validate([
            'filiere_id' => 'required|integer|exists:filieres,id',

            'code_massar' => ['required', 'string', 'size:10', 'regex:/^[a-zA-Z][0-9]{9}$/'],

            'cin' => ['required', 'string', 'min:4', 'max:10', 'regex:/^[a-zA-Z]{1,2}[0-9]{4,8}$/'],

            'date_naissance' => 'required|date|before:-15 years|after:1980-01-01',

            'lieu_naissance' => 'required|string|min:2|max:100|regex:/^[\pL\s\-]+$/u',
            'nationalite' => 'required|string|min:2|max:50|regex:/^[\pL\s\-]+$/u',
            'sexe' => 'required|in:M,F',
            'ville_residence' => 'required|string|min:2|max:100|regex:/^[\pL\s\-]+$/u',

            'annee_bac' => 'required|integer|min:2020|max:' . date('Y'),
            'serie_bac' => 'required|string|min:2|max:100',
            'moyenne_bac' => 'required|numeric|between:10,20',

            'telephone' => ['required', 'string', 'regex:/^(?:\+212|0)[567]\d{8}$/'],

            'doc_cin' => 'required|file|mimes:pdf,jpg,jpeg,png|mimetypes:application/pdf,image/jpeg,image/png|max:300',
            'doc_bac' => 'required|file|mimes:pdf,jpg,jpeg,png|mimetypes:application/pdf,image/jpeg,image/png|max:300',
            'doc_releve' => 'required|file|mimes:pdf,jpg,jpeg,png|mimetypes:application/pdf,image/jpeg,image/png|max:300',
        ], [
            'code_massar.regex' => 'Le code Massar doit commencer par une lettre suivie de 9 chiffres.',
            'telephone.regex' => 'Le numéro de téléphone doit être un numéro marocain valide (ex: 06... ou +212...).',
            'date_naissance.before' => 'Le candidat doit avoir au moins 15 ans.',
        ]);

        $candidature = Candidature::create(array_merge($validated, [
            'user_id' => Auth::id(),
            'session_academique_id' => $request->active_session->id,
            'statut' => 'SOUMIS',
            'date_soumission' => now(),
        ]));

        $this->uploadDocument($candidature, $request->file('doc_cin'), 'CIN');
        $this->uploadDocument($candidature, $request->file('doc_bac'), 'BAC');
        $this->uploadDocument($candidature, $request->file('doc_releve'), 'RELEVE_NOTES');

        return redirect()->route('candidat.dashboard')->with('success', 'Candidature soumise avec succès!');
    }


    public function update(Request $request, Candidature $candidature)
    {
        if ($candidature->user_id !== Auth::id()) abort(403, 'Accès non autorisé.');

        if ($candidature->statut !== 'SOUMIS') {
            return back()->with('error', 'Votre dossier ne peut plus être modifié.');
        }

        $validated = $request->validate([

            'code_massar' => ['required', 'string', 'size:10', 'regex:/^[a-zA-Z][0-9]{9}$/'],

            'cin' => ['required', 'string', 'min:4', 'max:10', 'regex:/^[a-zA-Z]{1,2}[0-9]{4,8}$/'],

            'date_naissance' => 'required|date|before:-15 years|after:1980-01-01',

            'lieu_naissance' => 'required|string|min:2|max:100|regex:/^[\pL\s\-]+$/u',
            'nationalite' => 'required|string|min:2|max:50|regex:/^[\pL\s\-]+$/u',
            'sexe' => 'required|in:M,F',
            'ville_residence' => 'required|string|min:2|max:100|regex:/^[\pL\s\-]+$/u',

            'annee_bac' => 'required|integer|min:2020|max:' . date('Y'),
            'serie_bac' => 'required|string|min:2|max:100',
            'moyenne_bac' => 'required|numeric|between:10,20',

            'telephone' => ['required', 'string', 'regex:/^(?:\+212|0)[567]\d{8}$/'],

            'doc_cin' => 'nullable|file|mimes:pdf,jpg,jpeg,png|mimetypes:application/pdf,image/jpeg,image/png|max:300',
            'doc_bac' => 'nullable|file|mimes:pdf,jpg,jpeg,png|mimetypes:application/pdf,image/jpeg,image/png|max:300',
            'doc_releve' => 'nullable|file|mimes:pdf,jpg,jpeg,png|mimetypes:application/pdf,image/jpeg,image/png|max:300',
        ], [
            'code_massar.regex' => 'Le code Massar doit commencer par une lettre suivie de 9 chiffres.',
            'telephone.regex' => 'Le numéro de téléphone doit être un numéro marocain valide (ex: 06... ou +212...).',
            'date_naissance.before' => 'Le candidat doit avoir au moins 15 ans.',
        ]);

        $candidature->update($validated);

        if ($request->hasFile('doc_cin')) $this->uploadDocument($candidature, $request->file('doc_cin'), 'CIN');
        if ($request->hasFile('doc_bac')) $this->uploadDocument($candidature, $request->file('doc_bac'), 'BAC');
        if ($request->hasFile('doc_releve')) $this->uploadDocument($candidature, $request->file('doc_releve'), 'RELEVE_NOTES');

        return redirect()->route('candidat.dashboard')->with('success', 'Candidature mise à jour!');
    }

    public function destroy(Candidature $candidature)
    {
        if ($candidature->user_id !== Auth::id()) abort(403);

        if (in_array($candidature->statut, [CandidatureStatut::REJETE, CandidatureStatut::SOUMIS])) {
            $candidature->delete();
            return back()->with('success', 'Candidature annulée.');
        }

        return back()->with('error', 'Impossible d\'annuler une candidature en cours de traitement.');
    }

    public function downloadProgramme(Filiere $filiere)
    {
        if (!$filiere->programme) {
            return back()->with('error', 'Le programme n\'est pas encore disponible pour cette filière.');
        }

        $filiere->load('etablissement');

        $pdf = Pdf::loadView('pdf.programme', [
            'filiere' => $filiere,
            'programme' => $filiere->programme
        ]);

        return $pdf->download("Programme_{$filiere->id}.pdf");
    }

    public function downloadAttestation(Candidature $candidature)
    {
        if ($candidature->user_id !== Auth::id()) abort(403);
        if ($candidature->statut !== 'VALIDE') abort(404, "Attestation non disponible.");

        $candidature->load(['user', 'filiere.etablissement']);

        $pdf = Pdf::loadView('pdf.attestation', [
            'candidature' => $candidature,
            'date' => now()->format('d/m/Y H:i')
        ]);

        return $pdf->download("Attestation_{$candidature->id}.pdf");
    }

    private function uploadDocument(Candidature $candidature, $file, $type)
    {
        $oldDocument = $candidature->documents()->where('type', $type)->first();

        if ($oldDocument) {
            Storage::disk('public')->delete($oldDocument->chemin_fichier);
            $oldDocument->forceDelete();
        }

        $path = $file->store("candidatures/{$candidature->id}", 'public');

        $candidature->documents()->create([
            'type' => $type,
            'chemin_fichier' => $path
        ]);
    }
}

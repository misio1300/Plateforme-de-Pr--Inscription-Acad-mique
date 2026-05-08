<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Enums\CandidatureStatut;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class CandidatureManagerController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::user();

        $query = Candidature::whereHas('filiere', function ($q) use ($admin) {
            $q->where('etablissement_id', $admin->etablissement_id);
        })
            ->with(['user', 'filiere.etablissement'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code_massar', 'like', "%{$search}%")
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('statut') && $request->statut !== 'ALL') {
            $query->where('statut', $request->statut);
        }

        return Inertia::render('Admin/Candidatures/Index', [
            'candidatures' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['search', 'statut']),
            'statuts' => ['SOUMIS', 'EN_VERIFICATION', 'CORRECTION', 'VALIDE', 'REJETE']
        ]);
    }

    public function show(Candidature $candidature)
    {
        $admin = Auth::user();

        if ($candidature->filiere->etablissement_id !== $admin->etablissement_id) {
            abort(403, "Acesso negado.");
        }

        if ($candidature->statut === 'SOUMIS') {
            $candidature->update(['statut' => 'EN_VERIFICATION']);
        }

        $candidature->load(['user', 'filiere.etablissement', 'documents']);

        return Inertia::render('Admin/Candidatures/Show', [
            'candidature' => $candidature
        ]);
    }

    public function updateStatus(Request $request, Candidature $candidature)
    {
        $validated = $request->validate([
            'statut' => ['required', Rule::enum(CandidatureStatut::class)],
            'motif_rejet' => [
                Rule::requiredIf(fn() => in_array($request->statut, ['REJETE', 'CORRECTION'])),
                'nullable',
                'string',
                'max:500'
            ],
        ]);

        $candidature->update($validated);

        return back()->with('success', "Le statut a été mis à jour: {$candidature->statut->value}");
    }
}

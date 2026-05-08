<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Enums\CandidatureStatut;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class CandidatureManagerController extends Controller
{
    public function index(Request $request)
    {
        $query = Candidature::with(['user', 'filiere.etablissement'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code_massar', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        return Inertia::render('Admin/Candidatures/Index', [
            'candidatures' => $query->paginate(15)->withQueryString(),
            'filters' => $request->only(['statut', 'search']),
            'statuts' => CandidatureStatut::cases()
        ]);
    }

    public function show(Candidature $candidature)
    {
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
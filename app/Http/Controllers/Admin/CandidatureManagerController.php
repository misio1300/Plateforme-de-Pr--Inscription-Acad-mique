<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\SessionAcademique;
use App\Models\Filiere;
use App\Enums\CandidatureStatut;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CandidaturesExport;

class CandidatureManagerController extends Controller
{

    public function index(Request $request)
    {
        $admin = Auth::user();
        $etabId = $admin->etablissement_id;

        $sessions = SessionAcademique::orderBy('date_debut', 'desc')->get();

        $currentSession = $sessions->firstWhere('est_actif', true) ?? $sessions->first();

        $selectedSessionId = $request->query('session_id');

        if ($selectedSessionId === 'tous') {
            $filterSessionId = null;
        } else {
            $filterSessionId = $selectedSessionId ?? $currentSession?->id;
        }

        $stats = [
            'total_filieres' => Filiere::where('etablissement_id', $etabId)->count(),

            'total_candidatures' => Candidature::withTrashed()
                ->whereHas('filiere', fn($q) => $q->where('etablissement_id', $etabId))
                ->when($filterSessionId, fn($q) => $q->where('session_academique_id', $filterSessionId))
                ->count(),

            'candidatures_annulees' => Candidature::onlyTrashed()
                ->whereHas('filiere', fn($q) => $q->where('etablissement_id', $etabId))
                ->when($filterSessionId, fn($q) => $q->where('session_academique_id', $filterSessionId))
                ->count(),

            'inscriptions_recentes' => Candidature::withTrashed()
                ->whereHas('filiere', fn($q) => $q->where('etablissement_id', $etabId))
                ->when($filterSessionId, fn($q) => $q->where('session_academique_id', $filterSessionId))
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
        ];

        $chartData = Filiere::where('etablissement_id', $etabId)
            ->withCount(['candidatures' => function ($query) use ($filterSessionId) {
                $query->withTrashed();
                if ($filterSessionId) {
                    $query->where('session_academique_id', $filterSessionId);
                }
            }])
            ->get()
            ->map(function ($filiere) {
                return [
                    'code' => $filiere->nom,
                    'candidats_count' => $filiere->candidatures_count,
                ];
            });

        $historique = SessionAcademique::withCount([
            'candidatures as total_inscrits' => function ($query) use ($etabId) {
                $query->withTrashed()->whereHas('filiere', fn($q) => $q->where('etablissement_id', $etabId));
            },
            'candidatures as total_admis' => function ($query) use ($etabId) {
                $query->withTrashed()->where('statut', 'VALIDE')->whereHas('filiere', fn($q) => $q->where('etablissement_id', $etabId));
            },
            'candidatures as total_rejetes' => function ($query) use ($etabId) {
                $query->withTrashed()->where('statut', 'REJETE')->whereHas('filiere', fn($q) => $q->where('etablissement_id', $etabId));
            },
        ])
            ->orderBy('date_debut', 'desc')
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'admin' => $admin,
            'sessions' => $sessions,
            'selectedSession' => $selectedSessionId ?? $currentSession?->id,
            'stats' => $stats,
            'chartData' => $chartData,
            'historique' => $historique,
        ]);
    }

    public function gererCandidatures(Request $request)
    {
        $admin = Auth::user();

        $currentSession = SessionAcademique::where('est_actif', true)->first()
            ?? SessionAcademique::latest()->first();

        $query = Candidature::where('session_academique_id', $currentSession?->id)
            ->whereHas('filiere', function ($q) use ($admin) {
                $q->where('etablissement_id', $admin->etablissement_id);
            })
            ->whereHas('user')
            ->with(['user', 'filiere.etablissement'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code_massar', 'like', "%{$search}%")
                    ->orWhereHas('user', fn($u) => $u->where('nom', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('statut') && $request->statut !== 'ALL') {
            $query->where('statut', $request->statut);
        }

        return Inertia::render('Admin/Candidatures/Index', [
            'candidatures' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['search', 'statut']),
            'statuts' => ['SOUMIS', 'EN_VERIFICATION', 'VALIDE', 'REJETE']
        ]);
    }

    public function show($id)
    {
        $admin = Auth::user();

        $candidature = Candidature::findOrFail($id);

        if ($candidature->filiere->etablissement_id !== $admin->etablissement_id) {
            abort(403, "Accès refusé.");
        }

        if ($candidature->statut->value === 'SOUMIS') {
            $candidature->update(['statut' => 'EN_VERIFICATION']);
        }

        $candidature->load(['user', 'filiere.etablissement', 'documents']);

        return Inertia::render('Admin/Candidatures/Show', [
            'candidature' => $candidature
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $candidature = Candidature::findOrFail($id);

        $validated = $request->validate([
            'statut' => ['required', Rule::enum(CandidatureStatut::class)],
            'motif_rejet' => [
                Rule::requiredIf(fn() => in_array($request->statut, ['REJETE'])),
                'nullable',
                'string',
                'max:500'
            ],
        ]);

        $candidature->update($validated);

        return back()->with('success', "Le statut a été mis à jour: {$candidature->statut->value}");
    }


    public function admis(Request $request)
    {
        $admin = Auth::user();
        $etabId = $admin->etablissement_id;

        $sessions = SessionAcademique::orderBy('date_debut', 'desc')->get();
        $currentSession = $sessions->firstWhere('est_actif', true) ?? $sessions->first();

        $selectedSessionId = $request->query('session_id');

        if ($selectedSessionId === 'tous') {
            $filterSessionId = null; 
        } else {
            $filterSessionId = $selectedSessionId ?? $currentSession?->id; 
        }

        $query = Candidature::where('statut', 'VALIDE')
            ->whereHas('filiere', function ($q) use ($etabId) {
                $q->where('etablissement_id', $etabId);
            })
            ->when($filterSessionId, fn($q) => $q->where('session_academique_id', $filterSessionId))
            ->with(['user', 'filiere'])
            ->orderBy('updated_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code_massar', 'like', "%{$search}%")
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        return Inertia::render('Admin/Candidatures/Admis', [
            'candidatures' => $query->paginate(15)->withQueryString(),
            'filters' => $request->only(['search', 'session_id']),
            'sessions' => $sessions,
            'selectedSession' => $selectedSessionId ?? $currentSession?->id,
        ]);
    }


    public function exportExcel(Request $request)
    {
        $admin = Auth::user();
        $sessionId = $request->query('session_id');

        $fileName = 'candidats_admis_';

        if ($sessionId && $sessionId !== 'tous') {
            $session = SessionAcademique::find($sessionId);
            $fileName .= str_replace('/', '-', $session->nom) . '_';
        } else {
            $fileName .= 'global_';
        }

        $fileName .= now()->format('Y-m-d') . '.xlsx';

        $filterSessionId = ($sessionId === 'tous') ? null : $sessionId;

        return Excel::download(new CandidaturesExport($admin->etablissement_id, $filterSessionId), $fileName);
    }
}

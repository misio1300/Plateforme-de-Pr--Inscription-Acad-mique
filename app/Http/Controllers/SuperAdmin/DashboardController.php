<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Etablissement;
use App\Models\Filiere;
use App\Models\Candidature;
use App\Models\SessionAcademique;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $currentSession = SessionAcademique::where('est_actif', true)->first() 
            ?? SessionAcademique::latest()->first();

        $currentSessionId = $currentSession?->id;

        $stats = [
            'total_candidats' => User::where('role', 'CANDIDAT')->count(),
            'total_etablissements' => Etablissement::count(),
            'total_filieres' => Filiere::count(),
            'inscriptions_recentes' => Candidature::where('session_academique_id', $currentSessionId)
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
        ];

        $chartData = Etablissement::withCount(['candidatures' => function ($query) use ($currentSessionId) {
                if ($currentSessionId) {
                    $query->where('session_academique_id', $currentSessionId);
                }
            }])
            ->get()
            ->map(function ($etab) {
                return [
                    'code' => $etab->nom,
                    'candidats_count' => $etab->candidatures_count,
                ];
            });

        $recentUsers = User::where('role', 'CANDIDAT')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get(['nom', 'prenom', 'email', 'created_at']);

        $historique = SessionAcademique::withCount([
            
            'candidatures as total_inscrits' => function ($query) {
                $query->withTrashed();
            },
            'candidatures as total_admis' => function ($query) {
                $query->withTrashed()->where('statut', 'VALIDE');
            },
            'candidatures as total_rejetes' => function ($query) {
                $query->withTrashed()->where('statut', 'REJETE');
            },
        ])
        ->orderBy('date_debut', 'desc')
        ->get();

        return Inertia::render('SuperAdmin/Dashboard', [
            'sadmin' => Auth::user(),
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'chartData' => $chartData,
            'historique' => $historique,
        ]);
    }
}
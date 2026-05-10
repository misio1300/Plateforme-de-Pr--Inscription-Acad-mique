<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Etablissement;
use App\Models\Filiere;
use App\Models\AnnualBackup;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // KPIs Globals
        $stats = [
            'total_candidats' => User::where('role', 'CANDIDAT')->count(),
            'total_etablissements' => Etablissement::count(),
            'total_filieres' => Filiere::count(),
            'inscriptions_recentes' => User::where('role', 'CANDIDAT')
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
        ];

        $chartData = Etablissement::withCount('candidatures')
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

        $historique = AnnualBackup::orderBy('annee', 'desc')->get();

        return Inertia::render('SuperAdmin/Dashboard', [
            'sadmin' => Auth::user(),
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'chartData' => $chartData,
            'historique' => $historique,
        ]);
    }
}

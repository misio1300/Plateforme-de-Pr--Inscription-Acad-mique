<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Etablissement;
use App\Models\Filiere;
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

        $chartData = Etablissement::select('id', 'code', 'nom')
            ->withCount(['users as candidats_count' => function ($query) {
                $query->where('role', 'CANDIDAT');
            }])
            ->get();

        $recentUsers = User::where('role', 'CANDIDAT')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get(['nom', 'prenom', 'email', 'created_at']);

        return Inertia::render('SuperAdmin/Dashboard', [
            'sadmin' => Auth::user(),
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'chartData' => $chartData
        ]);
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Filiere;
use App\Models\Etablissement;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $admin = Auth::user();

        $etabId = $admin->etablissement_id;

        $etablissement = Etablissement::findOrFail($etabId);

        $stats = [
            'total_candidats' => User::where('role', 'CANDIDAT')
                                    ->where('etablissement_id', $etabId)
                                    ->count(),
            'total_filieres' => Filiere::where('etablissement_id', $etabId)->count(),
            // Exemplo de métrica de progresso: candidatos que já escolheram filière
            'candidats_complets' => User::where('role', 'CANDIDAT')
                                    ->where('etablissement_id', $etabId)
                                    ->whereNotNull('email_verified_at') // Exemplo de critério
                                    ->count(),
        ];

        // 2. Distribuição por Filière (dentro deste estabelecimento)
        $filieresData = Filiere::where('etablissement_id', $etabId)
            ->withCount(['users as candidatos_count' => function($query) {
                $query->where('role', 'CANDIDAT');
            }])
            ->get(['id', 'nom', 'code']);

        return Inertia::render('Admin/Dashboard', [
            'etablissement' => $etablissement,
            'stats' => $stats,
            'filieresData' => $filieresData,
        ]);
    }
}
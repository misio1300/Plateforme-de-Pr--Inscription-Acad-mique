<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AnnualBackup;
use App\Models\Candidature;
use App\Models\Etablissement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SuperAdminController extends Controller
{
    public function clotureIndex()
    {
        return Inertia::render('SuperAdmin/Cloture', [
            'candidatures_count' => Candidature::count(),
            'last_backup' => AnnualBackup::orderBy('annee', 'desc')->first(),
        ]);
    }


    public function runCloture(Request $request)
    {
        $request->validate(['confirmation' => 'required|string|in:CONFIRMER']);

        try {
            DB::beginTransaction();

            $totalInscrits = Candidature::count();
            
            if ($totalInscrits > 0) {
                $totalAdmis = Candidature::where('statut', 'VALIDE')->count();
                $totalRejetes = Candidature::where('statut', 'REJETE')->count();

                $statsJson = [
                    'par_etablissement' => Etablissement::withCount('candidatures')->get()->pluck('candidatures_count', 'nom'),
                    'par_sexe' => Candidature::select('sexe', DB::raw('count(*) as total'))->groupBy('sexe')->pluck('total', 'sexe'),
                    'par_serie' => Candidature::select('serie_bac', DB::raw('count(*) as total'))->groupBy('serie_bac')->pluck('total', 'serie_bac'),
                ];

                AnnualBackup::create([
                    'annee' => (int) date('Y'),
                    'total_inscrits' => $totalInscrits,
                    'total_admis' => $totalAdmis,
                    'total_rejetes' => $totalRejetes,
                    'stats_json' => $statsJson,
                ]);
            }

            Candidature::with('documents')->chunk(100, function ($candidatures) {
                foreach ($candidatures as $candidature) {
                    foreach ($candidature->documents as $document) {
                        if (Storage::disk('public')->exists($document->chemin_fichier)) {
                            Storage::disk('public')->delete($document->chemin_fichier);
                        }
                    }
                }
            });

            Candidature::query()->delete();

            User::where('role', 'candidat')->delete();

            DB::commit();

            return redirect()->route('superadmin.dashboard.index')->with('success', 'Session clôturée. Statistiques archivées avec succès.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['cloture' => "Erreur critique : " . $e->getMessage()]);
        }
    }
}
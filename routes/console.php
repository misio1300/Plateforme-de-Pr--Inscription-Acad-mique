<?php

use Illuminate\Support\Facades\Schedule;
use App\Models\SessionAcademique;
use App\Models\Candidature;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

Schedule::call(function () {
    $anneeActuelle = now()->year;
    $nomSession = "Année {$anneeActuelle}/" . ($anneeActuelle + 1);

    if (!SessionAcademique::where('nom', $nomSession)->exists()) {
        SessionAcademique::create([
            'nom'        => $nomSession,
            'date_debut' => Carbon::create($anneeActuelle, 9, 1, 9, 0, 0),
            'date_fin'   => Carbon::create($anneeActuelle, 10, 31, 18, 0, 0),
        ]);
        Log::info("La session académique [{$nomSession}] a été crée.");
    }
})->yearlyOn(1, 1, '00:01');

Schedule::call(function () {
    $now = now();

    $sessionsaouvrir = SessionAcademique::where('est_actif', false)
        ->where('date_debut', '<=', $now)
        ->where('date_fin', '>', $now)
        ->get();

    foreach ($sessionsaouvrir as $session) {
        $session->update(['est_actif' => true]);
        Log::info("La session [{$session->nom}] a été ouverte.");

        Candidature::where('session_academique_id', '!=', $session->id)
            ->chunk(100, function ($candidatures) {
                foreach ($candidatures as $candidature) {
                    $candidature->delete();
                }
            });
        Log::info("Purger: Soft-delete en cascade des anciennes candidatures exécuté.");
    }

    $sessionsafermer = SessionAcademique::where('est_actif', true)
        ->where('date_fin', '<=', $now)
        ->get();

    foreach ($sessionsafermer as $session) {
        $session->update(['est_actif' => false]);
        Log::info("La session [{$session->nom}] a été fermée automatiquement.");
    }
})->everyMinute()->name('ouvrir_fermer_session')->withoutOverlapping();

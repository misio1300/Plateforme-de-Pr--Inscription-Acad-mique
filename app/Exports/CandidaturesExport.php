<?php

namespace App\Exports;

use App\Models\Candidature;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class CandidaturesExport implements FromQuery, WithHeadings, WithMapping
{
    protected $etablissementId;
    protected $sessionId;

    public function __construct($etablissementId, $sessionId = null)
    {
        $this->etablissementId = $etablissementId;
        $this->sessionId = $sessionId;
    }


    public function query()
    {
        return Candidature::where('statut', 'VALIDE')
            ->whereHas('filiere', fn($q) => $q->where('etablissement_id', $this->etablissementId))
            ->when($this->sessionId, fn($q) => $q->where('session_academique_id', $this->sessionId))
            ->with(['user', 'filiere', 'sessionAcademique']); 
    }

    public function headings(): array
    {
        return [
            'ID Candidature',
            'Session Académique',
            'Nom Complet',
            'Email',
            'Sexe',
            'Date de Naissance',
            'Lieu de Naissance',
            'Nationalité',
            'Code Massar',
            'CIN',
            'Série BAC',
            'Moyenne BAC',
            'Année BAC',
            'Filière Affectée',
            'Téléphone',
            'Ville de Résidence',
            'Date de Soumission'
        ];
    }


    public function map($candidature): array
    {
        return [
            $candidature->id,
            $candidature->sessionAcademique?->nom ?? 'N/A',
            $candidature->user->nom . ' ' . $candidature->user->prenom,
            $candidature->user->email,
            $candidature->sexe,
            $candidature->date_naissance,
            $candidature->lieu_naissance,
            $candidature->nationalite,
            $candidature->code_massar,
            $candidature->cin,
            $candidature->serie_bac,
            $candidature->moyenne_bac,
            $candidature->annee_bac,
            $candidature->filiere->nom,
            $candidature->telephone,
            $candidature->ville_residence,
            $candidature->date_soumission
                ? Carbon::parse($candidature->date_soumission)->format('d/m/Y H:i')
                : 'N/A',
        ];
    }
}

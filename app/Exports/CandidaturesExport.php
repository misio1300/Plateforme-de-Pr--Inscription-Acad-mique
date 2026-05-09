<?php

namespace App\Exports;

use App\Models\Candidature;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CandidaturesExport implements FromQuery, WithHeadings, WithMapping
{
    protected $etablissementId;

    public function __construct($etablissementId)
    {
        $this->etablissementId = $etablissementId;
    }

    public function query()
    {
        return Candidature::where('statut', 'VALIDE')
            ->whereHas('filiere', fn($q) => $q->where('etablissement_id', $this->etablissementId))
            ->with(['user', 'filiere']);
    }

    public function headings(): array
    {
        return [
            'Nom Complet',
            'Email',
            'Sexe',
            'Date Naissance',
            'Code Massar',
            'CIN',
            'Série BAC',
            'Moyenne BAC',
            'Année BAC',
            'Filière',
            'Téléphone',
            'Ville'
        ];
    }

    public function map($candidature): array
    {
        return [
            $candidature->user->nom . ' ' . $candidature->user->prenom,
            $candidature->user->email,
            $candidature->sexe,
            $candidature->date_naissance,
            $candidature->code_massar,
            $candidature->cin,
            $candidature->serie_bac,
            $candidature->moyenne_bac,
            $candidature->annee_bac,
            $candidature->filiere->nom,
            $candidature->telephone,
            $candidature->ville_residence,
        ];
    }
}

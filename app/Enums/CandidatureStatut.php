<?php

namespace App\Enums;

enum CandidatureStatut: string
{
    case BROUILLON = 'BROUILLON';
    case SOUMIS = 'SOUMIS';
    case EN_VERIFICATION = 'EN_VERIFICATION';
    case VALIDE = 'VALIDE';
    case REJETE = 'REJETE';
    case CORRECTION = 'CORRECTION';

    public function label(): string
    {
        return match($this) {
            self::BROUILLON => 'Brouillon',
            self::SOUMIS => 'Soumis',
            self::EN_VERIFICATION => 'En Vérification',
            self::VALIDE => 'Validé (Admis)',
            self::REJETE => 'Rejeté',
            self::CORRECTION => 'Correction Requise',
        };
    }
}
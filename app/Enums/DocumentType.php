<?php

namespace App\Enums;

enum DocumentType: string
{
    case CIN = 'CIN';
    case BAC = 'BAC';
    case RELEVE_NOTES = 'RELEVE_NOTES';
    case PHOTO = 'PHOTO';
    case AUTRE = 'AUTRE';
}
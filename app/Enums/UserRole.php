<?php

namespace App\Enums;

enum UserRole: string
{
    case CANDIDAT = 'CANDIDAT';
    case ADMIN = 'ADMIN';
    case SUPERADMIN = 'SUPERADMIN';
}
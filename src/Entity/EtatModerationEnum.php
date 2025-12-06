<?php

namespace App\Entity;

enum EtatModerationEnum: string
{
    case EN_ATTENTE = 'en_attente';
    case VALIDE = 'valide';
}


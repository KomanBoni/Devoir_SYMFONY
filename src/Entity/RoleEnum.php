<?php

namespace App\Entity;

enum RoleEnum: string
{
    case UTILISATEUR = 'utilisateur';
    case MODERATEUR = 'moderateur';
    case ADMIN = 'admin';
}


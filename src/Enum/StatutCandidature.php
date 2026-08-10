<?php

namespace App\Enum;

enum StatutCandidature: string
{
    case Brouillon = 'Brouillon';
    case Envoyee = 'Envoyée';
    case Relancee = 'Relancée';
    case Entretien = 'Entretien';
    case Acceptee = 'Acceptée';
    case Refusee = 'Refusée';
}
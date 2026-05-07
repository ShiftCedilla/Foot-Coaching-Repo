<?php

namespace App\Enum;

enum PlayerPosition: string
{
    case Attaquant = 'attaquant';
    case Defenseur = 'defenseur';
    case Milieu    = 'milieu';
    case Gardien   = 'gardien';

    public function label(): string
    {
        return match($this) {
            self::Attaquant => 'Attaquant',
            self::Defenseur => 'Défenseur',
            self::Milieu    => 'Milieu',
            self::Gardien   => 'Gardien',
        };
    }
}

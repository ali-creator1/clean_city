<?php

namespace App\Enums;

enum StatutSignalement: string
{
    case EN_ATTENTE = 'en attente';
    case ASSIGNE = 'assigné';
    case EN_COURS = 'en cours';
    case TERMINE = 'terminé';

    public function label(): string
    {
        return match ($this) {
            self::EN_ATTENTE => 'En attente',
            self::ASSIGNE => 'Assigné',
            self::EN_COURS => 'En cours',
            self::TERMINE => 'Terminé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::EN_ATTENTE => 'secondary',
            self::ASSIGNE => 'info',
            self::EN_COURS => 'warning',
            self::TERMINE => 'success',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::EN_ATTENTE => 'bi-clock',
            self::ASSIGNE => 'bi-person-check',
            self::EN_COURS => 'bi-arrow-repeat',
            self::TERMINE => 'bi-check-circle',
        };
    }
}

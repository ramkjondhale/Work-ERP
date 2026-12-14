<?php

namespace App\Enums;

enum UserRole: int
{
    case CTO = 1;
    case HR = 2;
    case Manager = 3;
    case TeamLead = 4;
    case Developer = 5;

    public function label(): string
    {
        return match ($this) {
            self::CTO => 'CTO',
            self::HR => 'HR',
            self::Manager => 'Manager',
            self::TeamLead => 'Team Lead',
            self::Developer => 'Developer',
        };
    }
}

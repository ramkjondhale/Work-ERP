<?php

namespace App\Enums;

enum ApprovalLevel: int
{
    case TL = 1;
    case Manager = 2;
    case CTO = 3;

    public function label(): string
    {
        return match ($this) {
            self::TL => 'Team Lead',
            self::Manager => 'Manager',
            self::CTO => 'CTO',
        };
    }

    public function requiredRole(): UserRole
    {
        return match ($this) {
            self::TL => UserRole::TL,
            self::Manager => UserRole::Manager,
            self::CTO => UserRole::CTO,
        };
    }
}

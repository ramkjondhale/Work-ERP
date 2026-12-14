<?php

namespace App\Enums;

enum TaskStatus: int
{
    case Todo = 1;
    case InProgress = 2;
    case PendingApproval = 3;
    case Rework = 4;
    case Completed = 5;

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'To Do',
            self::InProgress => 'In Progress',
            self::PendingApproval => 'Pending Approval',
            self::Rework => 'Rework',
            self::Completed => 'Completed',
        };
    }
}

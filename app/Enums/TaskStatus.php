<?php

namespace App\Enums;

enum TaskStatus: int
{
    case ToDo = 1;
    case InProgress = 2;
    case InApproval = 3;
    case Completed = 4;

    public function label(): string
    {
        return match ($this) {
            self::ToDo => 'To Do',
            self::InProgress => 'In Progress',
            self::InApproval => 'In Approval',
            self::Completed => 'Completed',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ToDo => 'secondary',
            self::InProgress => 'info',
            self::InApproval => 'warning',
            self::Completed => 'success',
        };
    }
}

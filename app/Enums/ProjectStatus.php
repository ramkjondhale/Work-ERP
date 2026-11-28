<?php

namespace App\Enums;

enum ProjectStatus: int
{
    case Created = 1;
    case InProgress = 2;
    case Completed = 3;
    case Failed = 4;

    public function label(): string
    {
        return match ($this) {
            self::Created => 'Created',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
            self::Failed => 'Failed',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Created => 'secondary',
            self::InProgress => 'info',
            self::Completed => 'success',
            self::Failed => 'danger',
        };
    }
}

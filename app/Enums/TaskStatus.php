<?php

namespace App\Enums;

enum TaskStatus: int
{
    case Open = 1;
    case InProgress = 2;
    case InReview = 3;
    case Rework = 4;
    case Completed = 5;
    case Failed = 6;
}

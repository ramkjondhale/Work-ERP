<?php

namespace App\Enums;

enum ProjectStatus: int
{
    case Created = 1;
    case InProgress = 2;
    case Completed = 3;
    case Failed = 4;
}

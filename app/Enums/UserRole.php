<?php

namespace App\Enums;

enum UserRole: int
{
    case CTO = 1;
    case HR = 2;
    case Manager = 3;
    case TL = 4;
    case Developer = 5;
}

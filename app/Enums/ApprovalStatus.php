<?php

namespace App\Enums;

enum ApprovalStatus: int
{
    case NotSubmitted = 1;
    case PendingTL = 2;
    case PendingManager = 3;
    case PendingCTO = 4;
    case Approved = 5;
    case Rejected = 6;
}

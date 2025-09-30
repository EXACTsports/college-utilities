<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

enum EndorsementRequestStatus: string
{
    case REQUESTED = 'requested';
    case COMPLETED = 'completed';
    case ON_PROFILE = 'on_profile';
    case HIDDEN = 'hidden';
}

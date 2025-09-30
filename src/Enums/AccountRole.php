<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

enum AccountRole: string
{
    case ATHLETE = 'athlete';
    case PARENT = 'parent';
    case ADMIN = 'admin';
    case COACH = 'coach'; // Reserved for future use
}

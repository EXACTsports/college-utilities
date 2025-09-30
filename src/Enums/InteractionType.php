<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

enum InteractionType: string
{
    case EMAIL = 'email';
    case PROFILE_VIEW = 'profile_view';
    case PHONE_CALL = 'phone_call';
    // Add more as needed based on PRD/TDD
}

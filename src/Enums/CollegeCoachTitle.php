<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

use Illuminate\Support\Str;

enum CollegeCoachTitle: string
{
    case HeadCoach = 'head-coach';
    case AssistantCoach = 'assistant-coach';
    case Coach = 'coach';
    case RecruitingCoordinator = 'recruiting-coordinator';

    public function display(): string
    {
        return Str::headline($this->name);
    }
}

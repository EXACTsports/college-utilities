<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

enum Handedness: string
{
    case RIGHT = 'right';
    case LEFT = 'left';
    case AMBIDEXTROUS = 'ambidextrous';
}

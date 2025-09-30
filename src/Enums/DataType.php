<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

enum DataType: string
{
    case STRING = 'string';
    case INTEGER = 'integer';
    case FLOAT = 'float';
    case BOOLEAN = 'boolean';
    case DATE = 'date';
    // Add more as needed
}

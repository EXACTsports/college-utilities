<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS_CONSTANT)]
class CollegeMatchQuestion
{
    public function __construct(string $question) {}
}

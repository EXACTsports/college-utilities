<?php

declare(strict_types=1);

use ExactSports\CollegeUtilities\Enums\Division;
use ExactSports\CollegeUtilities\Enums\Gender;
use ExactSports\CollegeUtilities\Enums\Sport;

it('round trips established division values', function (): void {
    expect(Division::from('NCAA Division 2'))->toBe(Division::NCAA_Division2)
        ->and(Division::from('NAIA Division 1'))->toBe(Division::NAIA_Division1)
        ->and(Division::from(''))->toBe(Division::None)
        ->and(Division::tryFrom('NCAA D2'))->toBeNull();
});

it('returns authorized collegiate sports for each gender', function (): void {
    expect(Gender::Mens->sports()->contains(Sport::SwimmingAndDiving))->toBeTrue()
        ->and(Gender::Mens->sports()->contains(Sport::Softball))->toBeFalse()
        ->and(Gender::Womens->sports()->contains(Sport::SwimmingAndDiving))->toBeTrue()
        ->and(Gender::Womens->sports()->contains(Sport::Football))->toBeFalse();
});

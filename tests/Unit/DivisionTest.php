<?php

declare(strict_types=1);

use ExactSports\CollegeUtilities\Enums\Division;

it('accepts both NAIA division spellings during migration', function (): void {
    expect(Division::NAIA_Division2->value)->toBe('NAIA Division 2')
        ->and(Division::from('NAIA Divsion 2'))->toBe(Division::NAIA_Division2Legacy)
        ->and(Division::from('NAIA Division 2'))->toBe(Division::NAIA_Division2)
        ->and(Division::NAIA_Division2Legacy->canonical())->toBe(Division::NAIA_Division2)
        ->and(Division::NCAA_Division2->canonical())->toBe(Division::NCAA_Division2);
});

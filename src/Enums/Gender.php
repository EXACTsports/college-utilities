<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

use Illuminate\Support\Collection;

enum Gender: string
{
    case Mens = 'mens';
    case Womens = 'womens';

    /**
     * @return Collection<int, Sport>
     */
    public function sports(): Collection
    {
        return $this === Gender::Mens
            ? Sport::mens()
            : Sport::womens();
    }
}

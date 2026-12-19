<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

enum Division: string
{
    // NCAA
    case NCAA_Division1 = 'NCAA Division 1'; // 'Division I', 'NCCAA', 'NCCAA D1'
    case NCAA_Division2 = 'NCAA Division 2'; // 'Division II', 'NCAA D2', 'NCAA DII', 'NCAAD2'
    case NCAA_Division3 = 'NCAA Division 3'; // 'D3','Divsion 3', 'NCAA 3', 'NCAA D3'

    // NAIA
    case NAIA_Division1 = 'NAIA Division 1'; // 'NAIA'
    case NAIA_Division2 = 'NAIA Division 2'; // 'NAIA D2'

    /** @deprecated Read historical values only; use NAIA_Division2 for new writes. */
    case NAIA_Division2Legacy = 'NAIA Divsion 2';

    // NJCAA
    case NJCAA = 'NJCAA'; // 'NJCAA D1'

    // USCAA
    case USCAA = 'USCAA'; // 'USCAA D1', 'USCAA Division 2'

    case JuniorCollege = 'Junior / Community College';

    // No Governing Body That We Care About
    case International = 'International';
    case None = ''; // 'Other', 'Post Graduate School'

    public function canonical(): self
    {
        return $this === self::NAIA_Division2Legacy ? self::NAIA_Division2 : $this;
    }
}

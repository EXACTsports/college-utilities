<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

enum Division: string
{
    // NCAA
    case NCAA_Division1 = 'NCAA Division 1'; // 'Division I', 'NCCAA', 'NCCAA D1'
    case NCAA_Division2 = 'NCAA Division 2'; // 'Division II', 'NCAA D2', 'NCAA DII', 'NCAA Division II', 'NCAAD2'
    case NCAA_Division3 = 'NCAA Division 3'; // 'D3','Division III', 'Divsion 3', 'NCAA 3', 'NCAA D3'

    // NAIA
    case NAIA_Division1 = 'NAIA Division 1'; // 'NAIA'
    case NAIA_Division2 = 'NAIA Divsion 2'; // 'NAIA D2'

    // NJCAA
    case NJCAA = 'NJCAA'; // 'NJCAA D1'

    // USCAA
    case USCAA = 'USCAA'; // 'USCAA D1', 'USCAA Division 2'

    case JuniorCollege = 'Junior / Community College';

    // No Governing Body That We Care About
    case International = 'International';
    case None = ''; // 'Other', 'Post Graduate School'
}

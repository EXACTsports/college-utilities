<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

use ExactSports\CollegeUtilities\Attributes\CollegeMatchQuestion;

enum MatchAthletic: int
{
    // Sports (from App\Enums\Sport cases, in declared order). Values follow a bitwise pattern.
    #[CollegeMatchQuestion(question: 'Do you want to play basketball?')]
    case Basketball = 1 << 0;

    #[CollegeMatchQuestion(question: 'Do you want to play baseball?')]
    case Baseball = 1 << 1;

    #[CollegeMatchQuestion(question: 'Do you want to play softball?')]
    case Softball = 1 << 2;

    #[CollegeMatchQuestion(question: 'Do you want to play football?')]
    case Football = 1 << 3;

    #[CollegeMatchQuestion(question: 'Do you want to play soccer?')]
    case Soccer = 1 << 4;

    #[CollegeMatchQuestion(question: 'Do you want to play volleyball?')]
    case Volleyball = 1 << 5;

    #[CollegeMatchQuestion(question: 'Do you want to play tennis?')]
    case Tennis = 1 << 6;

    #[CollegeMatchQuestion(question: 'Do you want to play golf?')]
    case Golf = 1 << 7;

    #[CollegeMatchQuestion(question: 'Do you want to compete in swimming and diving?')]
    case SwimmingAndDiving = 1 << 8;

    #[CollegeMatchQuestion(question: 'Do you want to compete in track and field?')]
    case TrackAndField = 1 << 9;

    #[CollegeMatchQuestion(question: 'Do you want to compete in cross country?')]
    case CrossCountry = 1 << 10;

    #[CollegeMatchQuestion(question: 'Do you want to compete in wrestling?')]
    case Wrestling = 1 << 11;

    #[CollegeMatchQuestion(question: 'Do you want to play lacrosse?')]
    case Lacrosse = 1 << 12;

    #[CollegeMatchQuestion(question: 'Do you want to play ice hockey?')]
    case IceHockey = 1 << 13;

    #[CollegeMatchQuestion(question: 'Do you want to play field hockey?')]
    case FieldHockey = 1 << 14;

    #[CollegeMatchQuestion(question: 'Do you want to compete in rowing?')]
    case Rowing = 1 << 15;

    #[CollegeMatchQuestion(question: 'Do you want to play water polo?')]
    case WaterPolo = 1 << 16;

    #[CollegeMatchQuestion(question: 'Do you want to compete in gymnastics?')]
    case Gymnastics = 1 << 17;

    #[CollegeMatchQuestion(question: 'Do you want to compete in fencing?')]
    case Fencing = 1 << 18;

    #[CollegeMatchQuestion(question: 'Do you want to compete in bowling?')]
    case Bowling = 1 << 19;

    #[CollegeMatchQuestion(question: 'Do you want to compete in rifle?')]
    case Rifle = 1 << 20;

    #[CollegeMatchQuestion(question: 'Do you want to compete in skiing?')]
    case Skiing = 1 << 21;

    #[CollegeMatchQuestion(question: 'Do you want to play beach volleyball?')]
    case BeachVolleyball = 1 << 22;

    #[CollegeMatchQuestion(question: 'Do you want to play rugby?')]
    case Rugby = 1 << 23;
}

<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

use ExactSports\CollegeUtilities\Attributes\CollegeMatchQuestion;

enum MatchSocial: int
{
    // Location/Setting preferences
    #[CollegeMatchQuestion(question: 'Do you want to attend a college in an urban setting?')]
    case Urban = 1 << 0;

    #[CollegeMatchQuestion(question: 'Do you want to attend a college in a rural setting?')]
    case Rural = 1 << 1;

    #[CollegeMatchQuestion(question: 'Do you want to attend a college in a suburban setting?')]
    case Suburban = 1 << 2;

    // Institution type preferences
    #[CollegeMatchQuestion(question: 'Do you want to attend a public college or university?')]
    case Public = 1 << 3;

    #[CollegeMatchQuestion(question: 'Do you want to attend a private college or university?')]
    case Private = 1 << 4;

    // Size preferences
    #[CollegeMatchQuestion(question: 'Do you want to attend a small college (under 5,000 students)?')]
    case SmallSize = 1 << 5;

    #[CollegeMatchQuestion(question: 'Do you want to attend a medium-sized college (5,000-15,000 students)?')]
    case MediumSize = 1 << 6;

    #[CollegeMatchQuestion(question: 'Do you want to attend a large college (over 15,000 students)?')]
    case LargeSize = 1 << 7;

    // Academic program features
    #[CollegeMatchQuestion(question: 'Do you want a college with an honors program?')]
    case HonorsProgram = 1 << 8;

    #[CollegeMatchQuestion(question: 'Do you want a college that accepts the Common Application?')]
    case CommonApplication = 1 << 9;

    #[CollegeMatchQuestion(question: 'Do you want a college that offers online courses?')]
    case OnlineCourses = 1 << 10;

    #[CollegeMatchQuestion(question: 'Do you want a college that offers evening programs?')]
    case EveningPrograms = 1 << 11;

    // Campus life features
    #[CollegeMatchQuestion(question: 'Do you want a college with Greek life (fraternities/sororities)?')]
    case GreekLife = 1 << 12;

    #[CollegeMatchQuestion(question: 'Do you want a college with ROTC programs?')]
    case ROTC = 1 << 13;
}

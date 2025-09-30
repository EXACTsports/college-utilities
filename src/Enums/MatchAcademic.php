<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

use ExactSports\CollegeUtilities\Attributes\CollegeMatchQuestion;

enum MatchAcademic: int
{
    // Generated from database/import/majors.php keys (alphabetized). Values follow a bitwise pattern.
    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Agriculture & Natural Resources?')]
    case AgricultureNaturalResources = 1 << 0;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Architecture & Construction?')]
    case ArchitectureConstruction = 1 << 1;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Arts & Humanities?')]
    case ArtsHumanities = 1 << 2;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Biological Sciences?')]
    case BiologicalSciences = 1 << 3;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Business & Management?')]
    case BusinessManagement = 1 << 4;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Communication & Media?')]
    case CommunicationMedia = 1 << 5;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Computer Science & Information Technology?')]
    case ComputerScienceInformationTechnology = 1 << 6;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Education?')]
    case Education = 1 << 7;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Engineering?')]
    case Engineering = 1 << 8;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Family & Consumer Sciences?')]
    case FamilyConsumerSciences = 1 << 9;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Health Sciences?')]
    case HealthSciences = 1 << 10;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Law & Legal Studies?')]
    case LawLegalStudies = 1 << 11;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Library Science?')]
    case LibraryScience = 1 << 12;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Mathematics & Statistics?')]
    case MathematicsStatistics = 1 << 13;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Mechanic & Repair Technologies?')]
    case MechanicRepairTechnologies = 1 << 14;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Military Sciences?')]
    case MilitarySciences = 1 << 15;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Multidisciplinary Studies?')]
    case MultidisciplinaryStudies = 1 << 16;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Personal Services?')]
    case PersonalServices = 1 << 17;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Physical Sciences?')]
    case PhysicalSciences = 1 << 18;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Precision Production?')]
    case PrecisionProduction = 1 << 19;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Social Sciences?')]
    case SocialSciences = 1 << 20;

    #[CollegeMatchQuestion(question: 'Are you interested in majoring in Transportation & Logistics?')]
    case TransportationLogistics = 1 << 21;
}

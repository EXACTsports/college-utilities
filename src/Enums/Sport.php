<?php

declare(strict_types=1);

namespace ExactSports\CollegeUtilities\Enums;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

enum Sport: string
{
    case Basketball = 'basketball';
    case Baseball = 'baseball';
    case Softball = 'softball';
    case Football = 'football';
    case Soccer = 'soccer';
    case Volleyball = 'volleyball';
    case Tennis = 'tennis';
    case Golf = 'golf';
    case SwimmingAndDiving = 'swimming-and-diving';
    case TrackAndField = 'track-and-field';
    case CrossCountry = 'cross-country';
    case Wrestling = 'wrestling';
    case Lacrosse = 'lacrosse';
    case IceHockey = 'ice-hockey';
    case FieldHockey = 'field-hockey';
    case Rowing = 'rowing';
    case WaterPolo = 'water-polo';
    case Gymnastics = 'gymnastics';
    case Fencing = 'fencing';
    case Bowling = 'bowling';
    case Rifle = 'rifle';
    case Skiing = 'skiing';
    case BeachVolleyball = 'beach-volleyball';
    case Rugby = 'rugby';

    /**
     * Return a collection of all mens sports
     *
     * @return Collection<int, Sport>
     */
    public static function mens(): Collection
    {
        /** @var Collection<int, Sport> $filtered */
        $filtered = collect(self::cases())->filter(fn (self $sport) => $sport->hasMens())->values();

        return $filtered;
    }

    /**
     * Return a collection of all womens sports
     *
     * @return Collection<int, Sport>
     */
    public static function womens(): Collection
    {
        /** @var Collection<int, Sport> $filtered */
        $filtered = collect(self::cases())->filter(fn (self $sport) => $sport->hasWomens())->values();

        return $filtered;
    }

    /**
     * Check if the sport is sanctioned for men at the collegiate level.
     */
    public function hasMens(): bool
    {
        return match ($this) {
            self::Softball, self::FieldHockey, self::BeachVolleyball => false,
            default => true,
        };
    }

    /**
     * Check if the sport is sanctioned for women at the collegiate level.
     */
    public function hasWomens(): bool
    {
        return match ($this) {
            self::Baseball, self::Football => false,
            default => true,
        };
    }

    /**
     * Check if the sport is offered for a specified gender
     */
    public function has(string $gender): bool
    {
        return $gender === 'mens' ? $this->hasMens() : $this->hasWomens();
    }

    /**
     * Get the display name of the sport.
     */
    public function display(): string
    {
        return Str::headline($this->name);
    }
}

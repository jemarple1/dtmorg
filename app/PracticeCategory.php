<?php

namespace App;

enum PracticeCategory: string
{
    case Daily = 'daily';
    case Foundational = 'foundational';
    case Offering = 'offering';
    case Mantra = 'mantra';

    public function label(): string
    {
        return match ($this) {
            self::Daily => 'Dedicate your daily practice',
            self::Foundational => 'Foundational practices',
            self::Offering => 'Offering practices',
            self::Mantra => 'Mantras and community practices',
        };
    }

    public function introduction(): string
    {
        return match ($this) {
            self::Daily => 'Receive the entire prayer list each day, then dedicate the practice you already do.',
            self::Foundational => 'Refuge, bodhicitta, tonglen, and other practices that establish the path.',
            self::Offering => 'Lamps, prayer flags, sang, incense, and other offerings made for the benefit of beings.',
            self::Mantra => 'Website mantras and practices shared by the community.',
        };
    }

    public function usesRecitationCount(): bool
    {
        return $this === self::Mantra;
    }
}

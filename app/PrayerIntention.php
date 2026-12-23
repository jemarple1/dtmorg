<?php

namespace App;

enum PrayerIntention: string
{
    case Healing = 'healing';
    case LongLife = 'long_life';
    case Peace = 'peace';
    case Protection = 'protection';
    case SpiritualDevelopment = 'spiritual_development';
    case DeceasedLovedOnes = 'deceased_loved_ones';
    case FamilyAndFriends = 'family_and_friends';
    case AllSentientBeings = 'all_sentient_beings';
    case LovedOneSickOrDying = 'loved_one_sick_or_dying';
    case Projects = 'projects';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Healing => 'Healing',
            self::LongLife => 'Long life',
            self::Peace => 'Peace',
            self::Protection => 'Protection',
            self::SpiritualDevelopment => 'One’s own development',
            self::DeceasedLovedOnes => 'Deceased loved ones',
            self::FamilyAndFriends => 'Family and friends',
            self::AllSentientBeings => 'All sentient beings',
            self::LovedOneSickOrDying => 'A loved one who is sick or dying',
            self::Projects => 'A project or undertaking',
            self::Other => 'Other',
        };
    }
}

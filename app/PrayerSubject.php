<?php

namespace App;

enum PrayerSubject: string
{
    case Person = 'person';
    case Place = 'place';
    case Group = 'group';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Person => 'A person',
            self::Place => 'A place',
            self::Group => 'A group or organization',
            self::Other => 'Something else',
        };
    }

    public function namePrompt(): string
    {
        return match ($this) {
            self::Person => 'Name of the person',
            self::Place => 'Name of the place',
            self::Group => 'Name of the group or organization',
            self::Other => 'Who or what is this for',
        };
    }

    public function showsDeathDate(): bool
    {
        return $this === self::Person;
    }

    public function showsLocation(): bool
    {
        return in_array($this, [self::Group, self::Other], true);
    }
}

<?php

namespace App;

enum ReminderFrequency: string
{
    case Daily = 'daily';
    case EveryOtherDay = 'every_other_day';
    case Weekly = 'weekly';
    case Custom = 'custom';
    case None = 'none';

    public function label(): string
    {
        return match ($this) {
            self::Daily => 'Daily',
            self::EveryOtherDay => 'Every other day',
            self::Weekly => 'Weekly',
            self::Custom => 'Custom interval',
            self::None => 'No reminders',
        };
    }

    public function intervalDays(?int $customDays = null): ?int
    {
        return match ($this) {
            self::Daily => 1,
            self::EveryOtherDay => 2,
            self::Weekly => 7,
            self::Custom => max(1, $customDays ?? 1),
            self::None => null,
        };
    }
}

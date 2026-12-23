<?php

namespace App\Services;

use App\Models\Commitment;
use Carbon\CarbonImmutable;

class ReminderScheduler
{
    public function nextReminderAt(Commitment $commitment, ?CarbonImmutable $from = null): ?CarbonImmutable
    {
        if ($commitment->reminders_paused || $commitment->reminders_unsubscribed_at) {
            return null;
        }

        $timezone = $commitment->timezone ?: 'UTC';
        $from ??= CarbonImmutable::now($timezone);
        $time = substr((string) $commitment->reminder_time, 0, 5);
        [$hour, $minute] = array_map('intval', explode(':', $time));

        $candidate = $from->setTimezone($timezone)->setTime($hour, $minute, 0);

        if ($candidate->lessThanOrEqualTo($from)) {
            $candidate = $candidate->addDay();
        }

        $end = CarbonImmutable::parse($commitment->ends_on->toDateString(), $timezone)->endOfDay();

        if ($candidate->greaterThan($end)) {
            return null;
        }

        return $candidate->utc();
    }

    public function firstReminderAt(Commitment $commitment): ?CarbonImmutable
    {
        $timezone = $commitment->timezone ?: 'UTC';
        $start = CarbonImmutable::parse($commitment->starts_on->toDateString(), $timezone)->startOfDay();
        $now = CarbonImmutable::now($timezone);
        $from = $start->greaterThan($now) ? $start->subSecond() : $now;

        return $this->nextReminderAt($commitment, $from);
    }
}

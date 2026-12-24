<?php

namespace App\Support;

use App\Models\Mantra;
use App\Models\PrayerRequest;
use Illuminate\Support\Collection;

class DedicationText
{
    /**
     * @param  Collection<int, PrayerRequest>  $prayerRequests
     */
    public static function forPractice(Mantra $practice, Collection $prayerRequests): string
    {
        $lines = [
            'By this practice of '.$practice->name.', I dedicate the merit toward these prayer requests:',
            '',
        ];

        if ($prayerRequests->isEmpty()) {
            $lines[] = 'No public prayer requests are waiting at this time. May this practice still benefit all beings.';
        } else {
            foreach ($prayerRequests as $index => $prayerRequest) {
                $lines[] = ($index + 1).'. '.$prayerRequest->dedicationLine();
            }

            $lines[] = '';
        }

        $lines[] = 'May all beings benefit from this virtue.';

        return implode("\n", $lines);
    }
}

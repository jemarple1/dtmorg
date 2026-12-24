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
                $lines[] = ($index + 1).'. '.$prayerRequest->title;

                if ($prayerRequest->hasPersonDetails()) {
                    $details = collect([
                        $prayerRequest->person_name,
                        $prayerRequest->passed_on ? 'Passed away '.$prayerRequest->passed_on->format('F j, Y') : null,
                        $prayerRequest->location,
                    ])->filter()->implode(' · ');

                    if ($details !== '') {
                        $lines[] = $details;
                    }
                }

                $lines[] = $prayerRequest->description;

                if (filled($prayerRequest->dedication_instructions)) {
                    $lines[] = $prayerRequest->dedication_instructions;
                }

                if ($prayerRequest->hasRecitationGoal() || filled($prayerRequest->mantra_id)) {
                    $requested = 'Requested: '.$prayerRequest->mantraDisplayName();

                    if ($prayerRequest->hasRecitationGoal()) {
                        $requested .= ' · '.number_format($prayerRequest->recitation_goal).' recitations';
                    }

                    $lines[] = $requested;
                }

                $lines[] = '';
            }
        }

        $lines[] = 'May all beings benefit from this virtue.';

        return implode("\n", $lines);
    }
}

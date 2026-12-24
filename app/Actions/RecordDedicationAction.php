<?php

namespace App\Actions;

use App\DedicationVisibility;
use App\Models\Mantra;
use App\Models\MeritDedication;
use App\Models\PrayerRequest;

class RecordDedicationAction
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(array $data, ?PrayerRequest $prayerRequest = null): MeritDedication
    {
        $mantra = Mantra::query()->findOrFail($data['mantra_id']);

        return MeritDedication::query()->create([
            'prayer_request_id' => $prayerRequest?->id,
            'commitment_id' => $data['commitment_id'] ?? null,
            'mantra_id' => $mantra->id,
            'custom_mantra_name' => $mantra->is_custom_option ? ($data['custom_mantra_name'] ?? null) : null,
            'recitation_count' => $data['recitation_count'] ?? 1,
            'message' => $data['message'] ?? null,
            'name' => ($data['visibility'] ?? 'anonymous') === DedicationVisibility::Named->value
                ? ($data['name'] ?? null)
                : null,
            'visibility' => $data['visibility'] ?? DedicationVisibility::Anonymous->value,
        ]);
    }
}

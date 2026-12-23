<?php

namespace Tests\Feature;

use App\Models\Mantra;
use App\Models\PrayerRequest;
use Tests\TestCase;

class DedicationRecordingTest extends TestCase
{
    public function test_visitor_can_dedicate_practice_toward_a_public_request(): void
    {
        $mantra = Mantra::factory()->create();
        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'mantra_id' => $mantra->id,
        ]);

        $this->post(route('dedications.store', $prayerRequest), [
            'mantra_id' => $mantra->id,
            'recitation_count' => 108,
            'visibility' => 'anonymous',
            'message' => 'May you be well.',
        ])->assertRedirect(route('prayer-requests.show', $prayerRequest));

        $this->assertDatabaseHas('merit_dedications', [
            'prayer_request_id' => $prayerRequest->id,
            'recitation_count' => 108,
        ]);
    }
}

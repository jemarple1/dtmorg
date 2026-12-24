<?php

namespace Tests\Feature;

use App\Models\PrayerRequest;
use App\Models\PrayerRequestPhoto;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrayerRequestPhotoTest extends TestCase
{
    public function test_uploaded_photo_is_shown_from_the_stored_image_data(): void
    {
        Storage::fake('public');

        $photo = UploadedFile::fake()->image('kevin.jpg');

        $this->post(route('prayer-requests.store'), [
            'subject_type' => 'person',
            'subject_name' => 'Kevin Wimer',
            'need' => 'Stage 4 Cancer',
            'intention_phrase' => 'Healing',
            'photo' => $photo,
            'consent_to_publish' => '1',
        ])->assertRedirect(route('prayer-requests.received'));

        $prayerRequest = PrayerRequest::query()->where('title', 'Kevin Wimer')->first();

        $this->assertNotNull($prayerRequest);
        $prayerRequest->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        $this->get(route('prayer-requests.show', $prayerRequest))
            ->assertOk()
            ->assertSee(route('prayer-requests.photo', $prayerRequest), false);

        $this->get(route('prayer-requests.photo', $prayerRequest))
            ->assertOk()
            ->assertHeader('content-type', 'image/jpeg');
    }

    public function test_photo_remains_available_when_the_public_disk_file_is_missing(): void
    {
        Storage::fake('public');

        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'title' => 'Kevin Wimer',
            'photo_path' => 'prayer-requests/missing.jpg',
        ]);
        PrayerRequestPhoto::factory()->create([
            'prayer_request_id' => $prayerRequest->id,
            'mime' => 'image/jpeg',
            'data' => base64_encode('jpeg-bytes'),
        ]);

        $this->get(route('prayer-requests.photo', $prayerRequest))
            ->assertOk()
            ->assertHeader('content-type', 'image/jpeg')
            ->assertSee('jpeg-bytes', false);
    }

    public function test_pending_photo_is_hidden_from_guests(): void
    {
        $prayerRequest = PrayerRequest::factory()->pending()->create([
            'photo_path' => 'prayer-requests/pending.jpg',
        ]);
        PrayerRequestPhoto::factory()->create([
            'prayer_request_id' => $prayerRequest->id,
        ]);

        $this->get(route('prayer-requests.photo', $prayerRequest))
            ->assertNotFound();
    }

    public function test_admin_can_view_a_pending_photo(): void
    {
        $admin = User::factory()->admin()->create();
        $prayerRequest = PrayerRequest::factory()->pending()->create([
            'photo_path' => 'prayer-requests/pending.jpg',
        ]);
        PrayerRequestPhoto::factory()->create([
            'prayer_request_id' => $prayerRequest->id,
            'mime' => 'image/gif',
        ]);

        $this->actingAs($admin)
            ->get(route('prayer-requests.photo', $prayerRequest))
            ->assertOk()
            ->assertHeader('content-type', 'image/gif');
    }
}

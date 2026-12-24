<?php

namespace Tests\Feature;

use App\Models\Mantra;
use App\Models\MeritDedication;
use App\Models\PrayerRequest;
use App\PrayerRequestStatus;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrayerRequestPageTest extends TestCase
{
    public function test_prayer_request_can_be_submitted_with_person_details_goal_and_photo(): void
    {
        Storage::fake('public');
        $this->freezeTime();

        $mantra = Mantra::factory()->create();
        $photo = UploadedFile::fake()->image('margaret.jpg');

        $this->post(route('prayer-requests.store'), [
            'subject_type' => 'person',
            'subject_name' => 'Margaret Hale',
            'need' => 'died',
            'intention_phrase' => 'Rebirth in Sukhavati',
            'has_died' => '1',
            'passed_on' => '2026-11-02',
            'location' => 'Santa Fe, New Mexico',
            'recitation_goal' => 10000,
            'photo' => $photo,
            'description' => 'Please include Margaret and her family in your practice.',
            'mantra_id' => $mantra->id,
            'consent_to_publish' => '1',
        ])->assertRedirect(route('prayer-requests.received'));

        $prayerRequest = PrayerRequest::query()->where('title', 'Margaret Hale')->first();

        $this->assertNotNull($prayerRequest);
        $this->assertSame(PrayerRequestStatus::Pending, $prayerRequest->status);
        $this->assertSame('Margaret Hale', $prayerRequest->person_name);
        $this->assertSame('died', $prayerRequest->need);
        $this->assertSame('Rebirth in Sukhavati', $prayerRequest->intention_phrase);
        $this->assertSame('2026-11-02', $prayerRequest->passed_on?->toDateString());
        $this->assertSame('Santa Fe, New Mexico', $prayerRequest->location);
        $this->assertSame(10000, $prayerRequest->recitation_goal);
        $this->assertNotNull($prayerRequest->photo_path);
        Storage::disk('public')->assertExists($prayerRequest->photo_path);
        $this->assertNotNull($prayerRequest->photo);
        $this->assertSame('image/jpeg', $prayerRequest->photo->mime);
    }

    public function test_non_image_photo_is_rejected(): void
    {
        $this->from(route('prayer-requests.create'))
            ->post(route('prayer-requests.store'), [
                'subject_type' => 'person',
                'subject_name' => 'A friend',
                'need' => 'illness',
                'intention_phrase' => 'Healing',
                'consent_to_publish' => '1',
                'photo' => UploadedFile::fake()->create('notes.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect(route('prayer-requests.create'))
            ->assertSessionHasErrors([
                'photo' => 'Please upload a photo as a JPG, PNG, or WebP image.',
            ]);

        $this->assertDatabaseMissing('prayer_requests', [
            'title' => 'A friend',
        ]);
    }

    public function test_public_page_shows_person_details_goal_progress_practice_guidance_and_share_links(): void
    {
        $this->freezeTime();

        $mantra = Mantra::factory()->create([
            'name' => 'Amitabha mantra',
            'transliteration' => 'Om amideva hrih',
            'description' => 'A mantra of Amitabha, often recited for the deceased.',
            'tradition_notes' => 'Also practiced in Pure Land traditions.',
        ]);
        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'title' => 'Margaret Hale',
            'person_name' => 'Margaret Hale',
            'need' => 'died',
            'intention_phrase' => 'Rebirth in Sukhavati',
            'passed_on' => '2026-11-02',
            'location' => 'Santa Fe, New Mexico',
            'recitation_goal' => 1000,
            'photo_path' => 'prayer-requests/margaret.jpg',
            'description' => 'Please include Margaret and her family in your practice.',
            'mantra_id' => $mantra->id,
            'intention' => 'deceased_loved_ones',
        ]);
        MeritDedication::factory()->create([
            'prayer_request_id' => $prayerRequest->id,
            'mantra_id' => $mantra->id,
            'recitation_count' => 250,
        ]);

        $this->get(route('prayer-requests.show', $prayerRequest))
            ->assertOk()
            ->assertSee('Margaret Hale')
            ->assertSee('died November 2, 2026')
            ->assertSee('Passed away November 2, 2026')
            ->assertSee('Santa Fe, New Mexico')
            ->assertSee('250 of 1,000 recitations')
            ->assertSee('25% of the goal')
            ->assertSee('How to practice Amitabha mantra')
            ->assertSee('Om amideva hrih')
            ->assertSee('Share this request')
            ->assertSee('Facebook')
            ->assertSee('WhatsApp')
            ->assertSee('Copy link')
            ->assertSee('og:image', false)
            ->assertSeeInOrder([
                'Margaret Hale',
                'Passed away November 2, 2026',
                'Santa Fe, New Mexico',
                'Practice',
                'How to practice Amitabha mantra',
                'Dedicate Merit',
            ]);
    }

    public function test_public_page_omits_the_progress_bar_when_there_is_no_goal(): void
    {
        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'title' => 'Healing for a neighbor',
            'recitation_goal' => null,
        ]);

        $this->get(route('prayer-requests.show', $prayerRequest))
            ->assertOk()
            ->assertSee('recitations have been dedicated toward this request')
            ->assertDontSee('of the goal')
            ->assertDontSee('role="progressbar"', false);
    }

    public function test_public_page_offers_any_sincere_practice_when_none_was_requested(): void
    {
        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'title' => 'Kevin Wimer',
            'person_name' => 'Kevin Wimer',
            'need' => 'Stage 4 Cancer',
            'intention_phrase' => 'Healing',
            'mantra_id' => null,
        ]);

        $this->get(route('prayer-requests.show', $prayerRequest))
            ->assertOk()
            ->assertSee('Offer any sincere practice')
            ->assertSee('No specific practice was requested. Offer the practice you already do.')
            ->assertDontSee('How to practice Any sincere practice')
            ->assertDontSee('recite with a sincere heart');
    }

    public function test_public_page_escapes_person_name_and_location(): void
    {
        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'person_name' => "Margaret <script>alert('xss')</script>",
            'location' => "Santa Fe <script>alert('xss')</script>",
        ]);

        $this->get(route('prayer-requests.show', $prayerRequest))
            ->assertOk()
            ->assertSee('Margaret &lt;script&gt;', false)
            ->assertSee('Santa Fe &lt;script&gt;', false)
            ->assertDontSee("<script>alert('xss')</script>", false);
    }

    public function test_index_lists_requests_as_name_need_and_intention(): void
    {
        PrayerRequest::factory()->approved()->create([
            'title' => 'Devin P Donovan',
            'person_name' => 'Devin P Donovan',
            'need' => 'overdosed',
            'intention_phrase' => 'Rebirth in Sukhavati',
        ]);

        $this->get(route('prayer-requests.index'))
            ->assertOk()
            ->assertSee('For')
            ->assertSee('Why')
            ->assertSee('Praying for')
            ->assertSee('Devin P Donovan')
            ->assertSee('overdosed')
            ->assertSee('Rebirth in Sukhavati');
    }
}

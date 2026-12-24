<?php

namespace Tests\Feature;

use App\Mail\PrayerRequestMail;
use App\Models\Commitment;
use App\Models\EmailPreference;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PrayerRequestDistributionTest extends TestCase
{
    public function test_approved_prayer_request_is_emailed_to_reciters_of_every_mantra(): void
    {
        Mail::fake();

        $requestedMantra = Mantra::factory()->create();
        $otherMantra = Mantra::factory()->create();
        $matchingReciter = Commitment::factory()->create([
            'mantra_id' => $requestedMantra->id,
        ]);
        $otherReciter = Commitment::factory()->create([
            'mantra_id' => $otherMantra->id,
        ]);

        EmailPreference::factory()->create([
            'email' => $matchingReciter->email,
            'email_hash' => $matchingReciter->email_hash,
            'mantra_ids' => [$requestedMantra->id],
        ]);
        EmailPreference::factory()->create([
            'email' => $otherReciter->email,
            'email_hash' => $otherReciter->email_hash,
            'mantra_ids' => [$otherMantra->id],
        ]);

        PrayerRequest::factory()->approved()->create([
            'mantra_id' => $requestedMantra->id,
        ]);

        $this->artisan('prayer-requests:distribute')->assertSuccessful();

        $this->assertSame(
            collect([$matchingReciter->email, $otherReciter->email])->sort()->values()->all(),
            Mail::sent(PrayerRequestMail::class)
                ->map(fn (PrayerRequestMail $mail): string => $mail->to[0]['address'])
                ->sort()
                ->values()
                ->all(),
        );
    }

    public function test_unsubscribed_reciter_does_not_receive_prayer_request_email(): void
    {
        Mail::fake();

        $mantra = Mantra::factory()->create();
        $reciter = Commitment::factory()->create([
            'mantra_id' => $mantra->id,
            'receive_prayer_requests' => false,
        ]);

        EmailPreference::factory()->create([
            'email' => $reciter->email,
            'email_hash' => $reciter->email_hash,
            'receive_prayer_requests' => false,
            'unsubscribed_all' => true,
        ]);

        PrayerRequest::factory()->approved()->create([
            'mantra_id' => $mantra->id,
        ]);

        $this->artisan('prayer-requests:distribute')->assertSuccessful();

        Mail::assertNothingSent();
    }

    public function test_prayer_request_email_is_shared_with_the_community(): void
    {
        $mantra = Mantra::factory()->create([
            'name' => 'Vajrasattva mantra',
        ]);
        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'title' => 'Healing for a neighbor',
            'mantra_id' => $mantra->id,
        ]);
        $prayerRequest->load('mantra');

        $mail = new PrayerRequestMail($prayerRequest, 'unsubscribe-token');

        $mail->assertSeeInHtml('A prayer request has been shared with the community.');
        $mail->assertSeeInHtml('Vajrasattva mantra');
        $mail->assertSeeInHtml('Healing for a neighbor');
        $mail->assertSeeInHtml('#1d4e89');
        $mail->assertSeeInHtml('#f7f4ea');
        $mail->assertSeeInHtml('Dedicate the Merit');
        $mail->assertDontSeeInHtml('those practicing');
    }

    public function test_approving_a_prayer_request_emails_opted_in_practitioners_immediately(): void
    {
        Mail::fake();

        $admin = User::factory()->admin()->create();
        $mantra = Mantra::factory()->create();
        $reciter = Commitment::factory()->create([
            'mantra_id' => $mantra->id,
        ]);
        EmailPreference::factory()->create([
            'email' => $reciter->email,
            'email_hash' => $reciter->email_hash,
            'mantra_ids' => [$mantra->id],
        ]);
        $prayerRequest = PrayerRequest::factory()->pending()->create([
            'mantra_id' => $mantra->id,
            'consent_to_publish' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.prayer-requests.approve', $prayerRequest))
            ->assertRedirect();

        Mail::assertSent(PrayerRequestMail::class, function (PrayerRequestMail $mail) use ($reciter): bool {
            return $mail->hasTo($reciter->email);
        });
        $this->assertNotNull($prayerRequest->fresh()->distributed_at);
    }

    public function test_a_second_approved_prayer_request_is_emailed_without_waiting(): void
    {
        Mail::fake();

        $mantra = Mantra::factory()->create();
        $reciter = Commitment::factory()->create([
            'mantra_id' => $mantra->id,
        ]);
        EmailPreference::factory()->create([
            'email' => $reciter->email,
            'email_hash' => $reciter->email_hash,
            'last_prayer_email_at' => now(),
            'mantra_ids' => [$mantra->id],
        ]);
        PrayerRequest::factory()->approved()->create([
            'mantra_id' => $mantra->id,
        ]);

        $this->artisan('prayer-requests:distribute')->assertSuccessful();

        Mail::assertSent(PrayerRequestMail::class, 1);
    }
}

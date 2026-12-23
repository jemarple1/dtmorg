<?php

namespace Tests\Feature;

use App\Mail\PrayerRequestDailyReportMail;
use App\Models\Mantra;
use App\Models\MeritDedication;
use App\Models\PrayerRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PrayerRequestDailyReportTest extends TestCase
{
    public function test_daily_report_mail_includes_the_day_count_and_running_total(): void
    {
        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'title' => 'Healing for a neighbor',
            'email' => 'requester@example.com',
        ]);

        $mail = new PrayerRequestDailyReportMail(
            $prayerRequest,
            Carbon::parse('2026-12-20'),
            216,
            540,
        );

        $mail->assertSeeInHtml('Healing for a neighbor');
        $mail->assertSeeInHtml('216');
        $mail->assertSeeInHtml('540');
        $mail->assertSeeInHtml('Opt out of these daily updates');
    }

    public function test_daily_report_is_sent_with_yesterdays_dedicated_recitations(): void
    {
        Mail::fake();
        $this->travelTo('2026-12-21 07:00:00');

        $mantra = Mantra::factory()->create();
        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'title' => 'Peace for a grieving family',
            'email' => 'family@example.com',
            'mantra_id' => $mantra->id,
        ]);

        $yesterday = MeritDedication::factory()->create([
            'prayer_request_id' => $prayerRequest->id,
            'mantra_id' => $mantra->id,
            'recitation_count' => 108,
        ]);
        $earlier = MeritDedication::factory()->create([
            'prayer_request_id' => $prayerRequest->id,
            'mantra_id' => $mantra->id,
            'recitation_count' => 21,
        ]);

        $yesterday->forceFill(['created_at' => '2026-12-20 09:00:00'])->save();
        $earlier->forceFill(['created_at' => '2026-12-19 09:00:00'])->save();

        $this->artisan('prayer-requests:send-daily-reports')->assertSuccessful();

        Mail::assertSent(PrayerRequestDailyReportMail::class, function (PrayerRequestDailyReportMail $mail) use ($prayerRequest): bool {
            return $mail->hasTo('family@example.com')
                && $mail->prayerRequest->is($prayerRequest)
                && $mail->dailyCount === 108
                && $mail->totalCount === 129;
        });

        $this->assertSame('2026-12-20', $prayerRequest->fresh()->last_dedication_report_on?->toDateString());
    }

    public function test_daily_report_is_not_sent_without_an_email(): void
    {
        Mail::fake();
        $this->travelTo('2026-12-21 07:00:00');

        PrayerRequest::factory()->approved()->create([
            'email' => null,
        ]);

        $this->artisan('prayer-requests:send-daily-reports')->assertSuccessful();

        Mail::assertNothingSent();
    }

    public function test_daily_report_is_not_sent_twice_for_the_same_day(): void
    {
        Mail::fake();
        $this->travelTo('2026-12-21 07:00:00');

        PrayerRequest::factory()->approved()->create([
            'email' => 'repeat@example.com',
        ]);

        $this->artisan('prayer-requests:send-daily-reports')->assertSuccessful();
        $this->artisan('prayer-requests:send-daily-reports')->assertSuccessful();

        Mail::assertSent(PrayerRequestDailyReportMail::class, 1);
    }

    public function test_signed_unsubscribe_stops_daily_dedication_reports(): void
    {
        Mail::fake();
        $this->travelTo('2026-12-21 07:00:00');

        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'email' => 'optout@example.com',
        ]);

        $url = URL::temporarySignedRoute(
            'prayer-requests.dedication-reports.unsubscribe',
            now()->addDay(),
            ['prayerRequest' => $prayerRequest->uuid],
        );

        $this->get($url)->assertOk()->assertSee('You will no longer receive daily updates');

        $this->artisan('prayer-requests:send-daily-reports')->assertSuccessful();

        Mail::assertNothingSent();
        $this->assertNotNull($prayerRequest->fresh()->dedication_reports_unsubscribed_at);
    }

    public function test_unsigned_dedication_report_unsubscribe_is_forbidden(): void
    {
        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'email' => 'unsigned@example.com',
        ]);

        $this->get(route('prayer-requests.dedication-reports.unsubscribe', $prayerRequest->uuid))
            ->assertForbidden();
    }
}

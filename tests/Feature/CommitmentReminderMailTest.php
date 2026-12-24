<?php

namespace Tests\Feature;

use App\Mail\CommitmentReminderMail;
use App\Models\Commitment;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CommitmentReminderMailTest extends TestCase
{
    public function test_daily_reminder_includes_the_mantra_intention_and_prayer_requests(): void
    {
        $mantra = Mantra::factory()->create([
            'name' => 'Avalokiteshvara mantra',
            'transliteration' => 'Om mani padme hum',
        ]);
        $commitment = Commitment::factory()->create([
            'mantra_id' => $mantra->id,
            'dedication_intention' => 'For my mother and all beings',
        ]);
        $mantraPrayer = PrayerRequest::factory()->approved()->create([
            'title' => 'Prayers for a sick child',
            'mantra_id' => $mantra->id,
        ]);
        $todaysPrayer = PrayerRequest::factory()->approved()->create([
            'title' => 'Peace for a grieving family',
        ]);

        $commitment->load('mantra');

        $mail = new CommitmentReminderMail(
            $commitment,
            PrayerRequest::query()->with('mantra')->whereKey($mantraPrayer->id)->get(),
            PrayerRequest::query()->with('mantra')->whereKey($todaysPrayer->id)->get(),
        );

        $mail->assertSeeInHtml('Avalokiteshvara mantra');
        $mail->assertSeeInHtml('Om mani padme hum');
        $mail->assertSeeInHtml('For my mother and all beings');
        $mail->assertSeeInHtml('Click Dedicate to confirm');
        $mail->assertSeeInHtml('Prayers for a sick child');
        $mail->assertSeeInHtml('Peace for a grieving family');
        $mail->assertSeeInHtml('Dedicate');
        $mail->assertSeeInHtml('Opt out of these emails');
    }

    public function test_daily_practice_reminder_does_not_include_a_recitation_amount(): void
    {
        $practice = Mantra::query()->where('slug', 'dedicate-daily-practice')->firstOrFail();
        $commitment = Commitment::factory()->create([
            'mantra_id' => $practice->id,
            'target_count' => 0,
            'dedication_intention' => 'Dedicate my daily practice for the benefit of all beings.',
        ]);
        $commitment->load('mantra');

        $mail = new CommitmentReminderMail(
            $commitment,
            PrayerRequest::query()->limit(0)->get(),
            PrayerRequest::query()->limit(0)->get(),
        );

        $mail->assertSeeInHtml('Dedicate your daily practice');
        $mail->assertSeeInHtml('Click Dedicate to confirm today’s practice.');
        $mail->assertDontSeeInHtml('recitations for today');
        $mail->assertDontSeeInHtml('Daily target');
    }

    public function test_due_reminder_includes_mantra_requests_from_the_commitment_period_and_todays_prayers(): void
    {
        Mail::fake();
        $this->freezeTime();

        $chosenMantra = Mantra::factory()->create(['name' => 'Manjushri mantra']);
        $otherMantra = Mantra::factory()->create(['name' => 'Tara mantra']);
        $commitment = Commitment::factory()->dueForReminder()->create([
            'mantra_id' => $chosenMantra->id,
            'starts_on' => now()->subDays(10)->toDateString(),
            'ends_on' => now()->addDays(20)->toDateString(),
            'dedication_intention' => 'Healing for all who are ill',
            'last_reminder_sent_at' => now()->subDay(),
        ]);

        PrayerRequest::factory()->approved()->create([
            'title' => 'A request for the chosen mantra this period',
            'approved_at' => now()->subDays(4),
            'mantra_id' => $chosenMantra->id,
        ]);
        PrayerRequest::factory()->approved()->create([
            'title' => 'A chosen mantra request submitted today',
            'approved_at' => now()->subHour(),
            'mantra_id' => $chosenMantra->id,
        ]);
        PrayerRequest::factory()->approved()->create([
            'title' => 'Another mantra request submitted today',
            'approved_at' => now()->subMinutes(10),
            'mantra_id' => $otherMantra->id,
        ]);
        PrayerRequest::factory()->approved()->create([
            'title' => 'An earlier request for another mantra',
            'approved_at' => now()->subDays(3),
            'mantra_id' => $otherMantra->id,
        ]);
        PrayerRequest::factory()->approved()->create([
            'title' => 'A chosen mantra request from before the commitment',
            'approved_at' => now()->subDays(12),
            'mantra_id' => $chosenMantra->id,
        ]);

        $this->artisan('reminders:send')->assertSuccessful();

        Mail::assertSent(CommitmentReminderMail::class, function (CommitmentReminderMail $mail): bool {
            return $mail->mantraPeriodPrayerRequests->pluck('title')->all() === [
                'A chosen mantra request submitted today',
                'A request for the chosen mantra this period',
            ] && $mail->todaysPrayerRequests->pluck('title')->all() === [
                'Another mantra request submitted today',
            ];
        });
    }
}

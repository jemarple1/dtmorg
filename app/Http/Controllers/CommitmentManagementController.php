<?php

namespace App\Http\Controllers;

use App\Actions\AdjustCommitmentProgressAction;
use App\Actions\RecordCommitmentProgressAction;
use App\Actions\RecordDedicationAction;
use App\CommitmentStatus;
use App\Http\Requests\ConfirmDailyPracticeRequest;
use App\Http\Requests\StoreCommitmentAdjustmentRequest;
use App\Http\Requests\StoreCommitmentProgressRequest;
use App\Http\Requests\StoreDedicationRequest;
use App\Http\Requests\UpdateReminderPreferencesRequest;
use App\Models\Commitment;
use App\Models\EmailPreference;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\ReminderFrequency;
use App\Services\CommitmentTokenService;
use App\Services\ReminderScheduler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use InvalidArgumentException;

class CommitmentManagementController extends Controller
{
    public function show(Request $request): View
    {
        $commitment = $this->commitment($request);
        $this->confirmEmail($commitment);

        return $this->dashboardView($request, $commitment, 'commitments.manage.dashboard');
    }

    public function showSigned(Commitment $commitment): View
    {
        $this->confirmEmail($commitment);

        return view('commitments.manage.dashboard', $this->dashboardData($commitment, null));
    }

    public function confirmSigned(Commitment $commitment, RecordCommitmentProgressAction $record): View
    {
        $this->confirmEmail($commitment);
        $commitment->loadMissing('mantra');

        $confirmedAmount = $commitment->todaysRecordedAmount();
        $amountToRecord = $commitment->isDailyPractice() ? 1 : $commitment->suggestedDailyAmount();

        if (
            $confirmedAmount === 0
            && ! $commitment->isComplete()
            && $commitment->status !== CommitmentStatus::Cancelled
            && $amountToRecord > 0
        ) {
            try {
                $record->handle($commitment, $amountToRecord, 'Daily dedication');
                $commitment->refresh();
                $confirmedAmount = $commitment->todaysRecordedAmount();
            } catch (InvalidArgumentException) {
                $confirmedAmount = 0;
            }
        }

        return view('commitments.manage.confirm', [
            'commitment' => $commitment,
            'confirmedAmount' => $confirmedAmount,
            'suggestedAmount' => $commitment->suggestedDailyAmount(),
            'confirmStoreUrl' => $this->signedConfirmStoreUrl($commitment),
            'manageUrl' => URL::temporarySignedRoute(
                'commitments.manage.signed',
                now()->addDays(14),
                ['commitment' => $commitment->uuid],
            ),
        ]);
    }

    public function storeConfirmSigned(
        ConfirmDailyPracticeRequest $request,
        Commitment $commitment,
        RecordCommitmentProgressAction $record,
    ): RedirectResponse {
        $this->confirmEmail($commitment);

        try {
            $record->handle(
                $commitment,
                $commitment->isDailyPractice() ? 1 : $request->integer('amount'),
            );
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['amount' => $exception->getMessage()]);
        }

        return redirect()
            ->to(URL::temporarySignedRoute(
                'commitments.manage.signed',
                now()->addDays(14),
                ['commitment' => $commitment->uuid],
            ))
            ->with('status', 'Today\'s mantras are confirmed. The merit is dedicated.');
    }

    public function progress(Request $request): View
    {
        return $this->dashboardView($request, $this->commitment($request), 'commitments.manage.progress');
    }

    public function history(Request $request): View
    {
        $commitment = $this->commitment($request);
        $commitment->load(['progressEntries' => fn ($query) => $query->latest('recorded_at'), 'adjustments' => fn ($query) => $query->latest()]);

        return view('commitments.manage.history', [
            'commitment' => $commitment,
            'token' => $request->attributes->get('commitment_token'),
        ]);
    }

    public function preferences(Request $request): View
    {
        $commitment = $this->commitment($request);

        return view('commitments.manage.preferences', [
            'commitment' => $commitment,
            'token' => $request->attributes->get('commitment_token'),
        ]);
    }

    public function storeProgress(StoreCommitmentProgressRequest $request, RecordCommitmentProgressAction $record): RedirectResponse
    {
        $commitment = $this->commitment($request);
        $record->handle(
            $commitment,
            $commitment->isDailyPractice() ? 1 : $request->integer('amount'),
            $request->input('note'),
        );

        return back()->with('status', 'Your practice has been recorded.');
    }

    public function storeAdjustment(StoreCommitmentAdjustmentRequest $request, AdjustCommitmentProgressAction $adjust): RedirectResponse
    {
        $adjust->handle($this->commitment($request), $request->integer('new_total'), $request->string('reason')->toString());

        return back()->with('status', 'The correction has been recorded in your practice history.');
    }

    public function updatePreferences(
        UpdateReminderPreferencesRequest $request,
        ReminderScheduler $scheduler,
    ): RedirectResponse {
        $commitment = $this->commitment($request);

        $commitment->fill([
            'reminder_frequency' => ReminderFrequency::Daily,
            'reminder_interval_days' => null,
            'reminder_time' => $request->input('reminder_time', substr((string) $commitment->reminder_time, 0, 5)),
            'timezone' => $request->input('timezone'),
            'reminders_paused' => false,
        ]);
        $commitment->next_reminder_at = $scheduler->firstReminderAt($commitment);
        $commitment->save();

        return back()->with('status', 'Your reminder preferences have been updated.');
    }

    public function pause(Request $request): RedirectResponse
    {
        $commitment = $this->commitment($request);
        $commitment->update([
            'reminders_paused' => true,
            'next_reminder_at' => null,
        ]);

        return back()->with('status', 'Reminders have been paused.');
    }

    public function resume(Request $request, ReminderScheduler $scheduler): RedirectResponse
    {
        $commitment = $this->commitment($request);
        $commitment->reminders_paused = false;
        $commitment->next_reminder_at = $scheduler->firstReminderAt($commitment);
        $commitment->save();

        return back()->with('status', 'Reminders have been resumed.');
    }

    public function cancel(Request $request): RedirectResponse
    {
        $commitment = $this->commitment($request);
        $commitment->update([
            'status' => CommitmentStatus::Cancelled,
            'cancelled_at' => now(),
            'next_reminder_at' => null,
        ]);

        return back()->with('status', 'Your commitment has been cancelled.');
    }

    public function unsubscribe(Request $request): View
    {
        $commitment = $this->commitment($request);
        $commitment->update([
            'reminders_unsubscribed_at' => now(),
            'next_reminder_at' => null,
            'receive_prayer_requests' => false,
        ]);

        EmailPreference::query()->where('email_hash', $commitment->email_hash)->update([
            'unsubscribed_all' => true,
            'receive_prayer_requests' => false,
        ]);

        return view('commitments.manage.unsubscribed');
    }

    public function unsubscribeSigned(Commitment $commitment): View
    {
        $commitment->update([
            'reminders_unsubscribed_at' => now(),
            'next_reminder_at' => null,
            'receive_prayer_requests' => false,
        ]);

        return view('commitments.manage.unsubscribed');
    }

    public function dedicate(
        StoreDedicationRequest $request,
        RecordDedicationAction $record,
    ): RedirectResponse {
        $commitment = $this->commitment($request);
        $prayerRequest = null;

        if ($request->filled('prayer_request_id')) {
            $prayerRequest = PrayerRequest::query()->publiclyVisible()->find($request->integer('prayer_request_id'));
        }

        $record->handle(array_merge($request->validated(), [
            'commitment_id' => $commitment->id,
        ]), $prayerRequest);

        return back()->with('status', 'The merit of this practice has been dedicated.');
    }

    public function emailUnsubscribe(string $token, CommitmentTokenService $tokens): View
    {
        $preference = $tokens->findPreference($token);
        abort_unless($preference, 404);

        $preference->update([
            'unsubscribed_all' => true,
            'receive_prayer_requests' => false,
        ]);

        Commitment::query()->where('email_hash', $preference->email_hash)->update([
            'receive_prayer_requests' => false,
        ]);

        return view('commitments.manage.unsubscribed');
    }

    private function commitment(Request $request): Commitment
    {
        /** @var Commitment $commitment */
        $commitment = $request->attributes->get('commitment');
        $commitment->loadMissing('mantra');

        return $commitment;
    }

    private function confirmEmail(Commitment $commitment): void
    {
        if ($commitment->email_confirmed_at) {
            return;
        }

        $commitment->email_confirmed_at = now();
        $commitment->next_reminder_at = app(ReminderScheduler::class)->firstReminderAt($commitment);
        $commitment->save();
    }

    private function dashboardView(Request $request, Commitment $commitment, string $view): View
    {
        $this->confirmEmail($commitment);

        return view($view, $this->dashboardData($commitment, $request->attributes->get('commitment_token')));
    }

    /**
     * @return array<string, mixed>
     */
    private function dashboardData(Commitment $commitment, ?string $token): array
    {
        $commitment->load(['mantra', 'progressEntries' => fn ($query) => $query->latest('recorded_at')->limit(8)]);

        return [
            'commitment' => $commitment,
            'token' => $token,
            'suggestedAmount' => $commitment->suggestedDailyAmount(),
            'confirmStoreUrl' => $token ? null : $this->signedConfirmStoreUrl($commitment),
            'prayerRequests' => PrayerRequest::query()
                ->with('mantra')
                ->publiclyVisible()
                ->orderedForChosenMantra($commitment->mantra_id)
                ->limit(8)
                ->get(),
            'mantras' => Mantra::commitmentOptions(),
        ];
    }

    private function signedConfirmStoreUrl(Commitment $commitment): string
    {
        return URL::temporarySignedRoute(
            'commitments.confirm.store.signed',
            now()->addDays(2),
            ['commitment' => $commitment->uuid],
        );
    }
}

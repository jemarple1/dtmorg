<?php

namespace App\Http\Controllers;

use App\Actions\RecordCommitmentProgressAction;
use App\Http\Requests\UpdateAccountCommitmentProgressRequest;
use App\Http\Requests\UpdateAccountPrayerRequestRequest;
use App\Models\Commitment;
use App\Models\PrayerRequest;
use App\PrayerIntention;
use App\PrayerRequestStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class AccountController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();

        return view('account.show', [
            'commitments' => $user->commitments()
                ->with('mantra')
                ->latest()
                ->get(),
            'prayerRequests' => $user->prayerRequests()
                ->with('mantra')
                ->latest()
                ->get(),
            'customPractices' => $user->customPractices()
                ->withCount('likes')
                ->latest()
                ->get(),
        ]);
    }

    public function showCommitment(Request $request, Commitment $commitment): View
    {
        abort_unless($commitment->user_id === $request->user()->id, 404);

        $commitment->load('mantra');

        return view('account.commitment', [
            'commitment' => $commitment,
        ]);
    }

    public function storeCommitmentProgress(
        UpdateAccountCommitmentProgressRequest $request,
        Commitment $commitment,
        RecordCommitmentProgressAction $record,
    ): RedirectResponse {
        try {
            $record->handle(
                $commitment,
                $commitment->isDailyPractice() ? 1 : $request->integer('amount'),
                $request->input('note'),
            );
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['amount' => $exception->getMessage()]);
        }

        return back()->with('status', $commitment->isDailyPractice()
            ? 'Today’s practice has been dedicated.'
            : 'Your recitations have been recorded.');
    }

    public function editPrayerRequest(Request $request, PrayerRequest $prayerRequest): View
    {
        abort_unless($prayerRequest->user_id === $request->user()->id, 404);

        return view('account.prayer-request', [
            'prayerRequest' => $prayerRequest->load('mantra'),
            'intentions' => PrayerIntention::cases(),
            'canEdit' => $prayerRequest->status === PrayerRequestStatus::Pending,
        ]);
    }

    public function updatePrayerRequest(
        UpdateAccountPrayerRequestRequest $request,
        PrayerRequest $prayerRequest,
    ): RedirectResponse {
        abort_unless($prayerRequest->status === PrayerRequestStatus::Pending, 403);

        $prayerRequest->update($request->safe()->only([
            'title',
            'need',
            'description',
            'intention',
            'intention_phrase',
            'person_name',
            'passed_on',
            'location',
            'recitation_goal',
        ]));

        return redirect()
            ->route('account')
            ->with('status', 'Your prayer request has been updated.');
    }
}

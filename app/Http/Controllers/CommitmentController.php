<?php

namespace App\Http\Controllers;

use App\Actions\CreateCommitmentAction;
use App\Http\Requests\StoreCommitmentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommitmentController extends Controller
{
    public function create(): RedirectResponse
    {
        return redirect()->route('dedicate.index');
    }

    public function store(StoreCommitmentRequest $request, CreateCommitmentAction $create): RedirectResponse
    {
        $result = $create->handle($request->commitmentData());

        return redirect()
            ->route('commitments.confirmation')
            ->with('commitment_confirmation', [
                'name' => $result['commitment']->name,
                'mantra' => $result['commitment']->mantraDisplayName(),
                'mantra_slug' => $result['commitment']->mantra?->slug,
                'target' => $result['commitment']->target_count,
                'daily' => $result['commitment']->dailyTarget(),
                'is_daily_practice' => $result['commitment']->isDailyPractice(),
                'receive_prayer_requests' => $result['commitment']->receive_prayer_requests,
            ]);
    }

    public function confirmation(): View|RedirectResponse
    {
        if (! session()->has('commitment_confirmation')) {
            return redirect()->route('dedicate.index');
        }

        return view('commitments.confirmation', [
            'confirmation' => session('commitment_confirmation'),
        ]);
    }
}

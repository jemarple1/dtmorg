<?php

namespace App\Http\Controllers;

use App\Actions\RecordDedicationAction;
use App\Http\Requests\StoreDedicationRequest;
use App\Models\PrayerRequest;
use Illuminate\Http\RedirectResponse;

class DedicationController extends Controller
{
    public function store(
        StoreDedicationRequest $request,
        PrayerRequest $prayerRequest,
        RecordDedicationAction $record,
    ): RedirectResponse {
        abort_unless($prayerRequest->isPubliclyVisible(), 404);

        $record->handle($request->validated(), $prayerRequest);

        return redirect()
            ->route('prayer-requests.show', $prayerRequest)
            ->with('status', 'Your dedication has been recorded. May this practice benefit all beings.');
    }
}

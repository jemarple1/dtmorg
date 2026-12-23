<?php

namespace App\Http\Controllers\Admin;

use App\Actions\RecordDedicationAction;
use App\DedicationVisibility;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LinkCommitmentAccumulationRequest;
use App\Http\Requests\Admin\LinkDedicationRequest;
use App\Models\Commitment;
use App\Models\MeritDedication;
use App\Models\PrayerRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccumulationController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', MeritDedication::class);

        $commitments = Commitment::query()
            ->with('mantra')
            ->withSum('dedications as dedicated_recitations', 'recitation_count')
            ->where('accumulated_count', '>', 0)
            ->whereRaw('accumulated_count > (select coalesce(sum(recitation_count), 0) from merit_dedications where merit_dedications.commitment_id = commitments.id)')
            ->latest('updated_at')
            ->paginate(20, ['*'], 'commitments');

        return view('admin.accumulations.index', [
            'dedications' => MeritDedication::query()
                ->unaffiliated()
                ->with(['mantra', 'commitment'])
                ->latest()
                ->paginate(20, ['*'], 'dedications'),
            'commitments' => $commitments,
            'prayerRequests' => PrayerRequest::query()
                ->publiclyVisible()
                ->orderBy('title')
                ->get(),
        ]);
    }

    public function linkDedication(
        LinkDedicationRequest $request,
        MeritDedication $dedication,
        AuditLogger $audit,
    ): RedirectResponse {
        $this->authorize('update', $dedication);

        abort_unless($dedication->prayer_request_id === null, 404);

        $prayerRequest = PrayerRequest::query()
            ->publiclyVisible()
            ->findOrFail($request->integer('prayer_request_id'));

        $dedication->update([
            'prayer_request_id' => $prayerRequest->id,
        ]);

        $audit->record('dedication.linked', $dedication, [
            'prayer_request_id' => $prayerRequest->id,
        ]);

        return back()->with('status', 'The dedication has been linked to the prayer request.');
    }

    public function linkCommitment(
        LinkCommitmentAccumulationRequest $request,
        Commitment $commitment,
        RecordDedicationAction $record,
        AuditLogger $audit,
    ): RedirectResponse {
        $this->authorize('update', $commitment);

        $prayerRequest = PrayerRequest::query()
            ->publiclyVisible()
            ->findOrFail($request->integer('prayer_request_id'));

        $amount = $request->integer('recitation_count');

        $dedication = DB::transaction(function () use ($commitment, $prayerRequest, $amount, $record): MeritDedication {
            $locked = Commitment::query()->whereKey($commitment->id)->lockForUpdate()->firstOrFail();
            $remaining = $locked->unaffiliatedAccumulations();

            if ($amount > $remaining) {
                throw ValidationException::withMessages([
                    'recitation_count' => 'That amount is more than the unaffiliated recitations remaining on this commitment.',
                ]);
            }

            return $record->handle([
                'commitment_id' => $locked->id,
                'mantra_id' => $locked->mantra_id,
                'custom_mantra_name' => $locked->custom_mantra_name,
                'recitation_count' => $amount,
                'visibility' => DedicationVisibility::Anonymous->value,
            ], $prayerRequest);
        });

        $audit->record('commitment.accumulation_linked', $commitment, [
            'prayer_request_id' => $prayerRequest->id,
            'recitation_count' => $amount,
            'dedication_id' => $dedication->id,
        ]);

        return back()->with('status', 'The unaffiliated accumulations have been linked to the prayer request.');
    }
}

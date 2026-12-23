<?php

namespace App\Http\Controllers\Admin;

use App\CommitmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Commitment;
use App\Services\AuditLogger;
use App\Services\CommitmentTokenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CommitmentController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Commitment::class);

        $commitments = Commitment::query()
            ->with('mantra')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = $request->string('q')->toString();
                $query->where(function ($inner) use ($term): void {
                    $inner->where('email_hash', CommitmentTokenService::hashEmail($term))
                        ->orWhere('name', 'like', '%'.$term.'%')
                        ->orWhereHas('mantra', fn ($mantra) => $mantra->where('name', 'like', '%'.$term.'%'));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.commitments.index', [
            'commitments' => $commitments,
        ]);
    }

    public function show(Commitment $commitment): View
    {
        $this->authorize('view', $commitment);
        $commitment->load(['mantra', 'progressEntries', 'adjustments']);

        return view('admin.commitments.show', ['commitment' => $commitment]);
    }

    public function pause(Commitment $commitment, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('update', $commitment);
        $commitment->update([
            'status' => CommitmentStatus::Paused,
            'reminders_paused' => true,
            'next_reminder_at' => null,
        ]);
        $audit->record('commitment.paused', $commitment);

        return back()->with('status', 'Commitment paused.');
    }

    public function cancel(Commitment $commitment, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('update', $commitment);
        $commitment->update([
            'status' => CommitmentStatus::Cancelled,
            'cancelled_at' => now(),
            'next_reminder_at' => null,
        ]);
        $audit->record('commitment.cancelled', $commitment);

        return back()->with('status', 'Commitment cancelled.');
    }

    public function export(): StreamedResponse
    {
        $this->authorize('viewAny', Commitment::class);

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['id', 'mantra', 'target', 'accumulated', 'status', 'starts_on', 'ends_on', 'created_at']);

            Commitment::query()->with('mantra')->orderBy('id')->chunk(200, function ($commitments) use ($handle): void {
                foreach ($commitments as $commitment) {
                    fputcsv($handle, [
                        $commitment->id,
                        $commitment->mantraDisplayName(),
                        $commitment->target_count,
                        $commitment->accumulated_count,
                        $commitment->status->value,
                        $commitment->starts_on->toDateString(),
                        $commitment->ends_on->toDateString(),
                        $commitment->created_at?->toDateTimeString(),
                    ]);
                }
            });

            fclose($handle);
        }, 'commitments.csv');
    }
}

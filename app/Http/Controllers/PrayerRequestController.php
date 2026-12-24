<?php

namespace App\Http\Controllers;

use App\Actions\CreatePrayerRequestAction;
use App\Http\Requests\StorePrayerRequestRequest;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\PrayerIntention;
use App\PrayerSubject;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PrayerRequestController extends Controller
{
    public function index(): View
    {
        return view('prayer-requests.index', [
            'prayerRequests' => PrayerRequest::query()
                ->publiclyVisible()
                ->with('mantra')
                ->withSum('dedications as dedicated_recitations', 'recitation_count')
                ->latest('approved_at')
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('prayer-requests.create', [
            'mantras' => Mantra::commitmentOptions(),
            'intentions' => PrayerIntention::cases(),
            'subjects' => PrayerSubject::cases(),
        ]);
    }

    public function store(StorePrayerRequestRequest $request, CreatePrayerRequestAction $create): RedirectResponse
    {
        $data = $request->prayerData();
        $data['user_id'] = $request->user()?->id;

        if (! $request->boolean('anonymous') && $request->user() && blank($data['email'] ?? null)) {
            $data['email'] = $request->user()->email;
        }

        if (! $request->boolean('anonymous') && $request->user() && blank($data['name'] ?? null)) {
            $data['name'] = $request->user()->name;
        }

        $prayerRequest = $create->handle($data);

        return redirect()
            ->route('prayer-requests.received')
            ->with('status', 'Your prayer request has been received and will be reviewed before it is shared.')
            ->with('daily_reports', filled($prayerRequest->email));
    }

    public function unsubscribeDedicationReports(PrayerRequest $prayerRequest): View
    {
        $prayerRequest->update([
            'dedication_reports_unsubscribed_at' => now(),
        ]);

        return view('prayer-requests.dedication-reports-unsubscribed');
    }

    public function received(): View
    {
        return view('prayer-requests.received');
    }

    public function show(PrayerRequest $prayerRequest): View
    {
        abort_unless($prayerRequest->isPubliclyVisible(), 404);

        $prayerRequest->load(['mantra', 'dedications' => fn ($query) => $query->with('mantra')->latest()->limit(12)]);
        $prayerRequest->loadSum('dedications as dedicated_recitations', 'recitation_count');

        return view('prayer-requests.show', [
            'prayerRequest' => $prayerRequest,
            'mantras' => Mantra::commitmentOptions(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePrayerRequestRequest;
use App\Jobs\SendPrayerRequestNotificationJob;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\PrayerRequestStatus;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PrayerRequestController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', PrayerRequest::class);

        $status = $request->string('status')->toString() ?: PrayerRequestStatus::Pending->value;

        return view('admin.prayer-requests.index', [
            'prayerRequests' => PrayerRequest::query()
                ->with('mantra')
                ->when($status !== 'all', fn ($query) => $query->where('status', $status))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
            'status' => $status,
        ]);
    }

    public function edit(PrayerRequest $prayerRequest): View
    {
        $this->authorize('update', $prayerRequest);

        return view('admin.prayer-requests.edit', [
            'prayerRequest' => $prayerRequest,
            'mantras' => Mantra::query()->ordered()->get(),
        ]);
    }

    public function update(UpdatePrayerRequestRequest $request, PrayerRequest $prayerRequest, AuditLogger $audit): RedirectResponse
    {
        $data = $request->safe()->except('photo');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('photo')) {
            if ($prayerRequest->photo_path) {
                Storage::disk('public')->delete($prayerRequest->photo_path);
            }

            $data['photo_path'] = $request->file('photo')->store('prayer-requests', 'public');
        }

        if ($data['status'] === PrayerRequestStatus::Approved->value && ! $prayerRequest->approved_at) {
            $data['approved_at'] = now();
        }

        if ($data['status'] === PrayerRequestStatus::Fulfilled->value) {
            $data['fulfilled_at'] = now();
        }

        if ($data['status'] === PrayerRequestStatus::Archived->value) {
            $data['archived_at'] = now();
        }

        $prayerRequest->update($data);
        $audit->record('prayer_request.updated', $prayerRequest, ['status' => $data['status']]);
        $this->sendPrayerRequestEmails($prayerRequest);

        return redirect()->route('admin.prayer-requests.index')->with('status', 'Prayer request updated.');
    }

    public function approve(PrayerRequest $prayerRequest, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('update', $prayerRequest);
        $prayerRequest->update([
            'status' => PrayerRequestStatus::Approved,
            'approved_at' => now(),
        ]);
        $audit->record('prayer_request.approved', $prayerRequest);
        $this->sendPrayerRequestEmails($prayerRequest);

        return back()->with('status', 'Prayer request approved.');
    }

    public function reject(PrayerRequest $prayerRequest, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('update', $prayerRequest);
        $prayerRequest->update(['status' => PrayerRequestStatus::Rejected]);
        $audit->record('prayer_request.rejected', $prayerRequest);

        return back()->with('status', 'Prayer request rejected.');
    }

    private function sendPrayerRequestEmails(PrayerRequest $prayerRequest): void
    {
        $prayerRequest->refresh();

        if ($prayerRequest->isPubliclyVisible() && $prayerRequest->distributed_at === null) {
            SendPrayerRequestNotificationJob::dispatchSync($prayerRequest->id);
        }
    }
}

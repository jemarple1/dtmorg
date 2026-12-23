<x-layout title="Prayer Requests" description="Public prayer requests offered for dedication of merit.">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Prayer Requests</h1>
        <hr class="page-rule">
        <p>A prayer request can be many things: a loved one who is sick or dying, one’s own development, a project, or another sincere intention. These requests have been reviewed before appearing here. Dedication counts reflect user-reported practice.</p>
        <p class="mt-3"><a href="{{ route('prayer-requests.create') }}" class="btn-primary">Submit a Prayer Request</a></p>
        <ul class="plain-list mt-6">
            @forelse ($prayerRequests as $prayerRequest)
                <li>
                    <a href="{{ route('prayer-requests.show', $prayerRequest) }}" class="font-display text-2xl">{{ $prayerRequest->title }}</a>
                    @if ($prayerRequest->hasPersonDetails())
                        <p class="mt-1">
                            @if (filled($prayerRequest->person_name)){{ $prayerRequest->person_name }}@endif
                            @if ($prayerRequest->passed_on) · Passed away {{ $prayerRequest->passed_on->format('F j, Y') }}@endif
                            @if (filled($prayerRequest->location)) · {{ $prayerRequest->location }}@endif
                        </p>
                    @endif
                    <p>{{ \Illuminate\Support\Str::limit($prayerRequest->description, 220) }}</p>
                    <p class="text-sm text-muted">{{ $prayerRequest->intention->label() }} · {{ $prayerRequest->mantraDisplayName() }} · {{ $prayerRequest->created_at->format('F j, Y') }} · {{ $prayerRequest->attribution() }}</p>
                    @if ($prayerRequest->hasRecitationGoal())
                        <p class="text-sm text-muted">{{ number_format($prayerRequest->dedicatedCount()) }} of {{ number_format($prayerRequest->recitation_goal) }} recitations</p>
                        <div class="progress-track mt-2"><div class="progress-fill" style="width: {{ $prayerRequest->goalProgressPercent() }}%"></div></div>
                    @else
                        <p class="text-sm text-muted">{{ number_format($prayerRequest->dedicatedCount()) }} recitations dedicated</p>
                    @endif
                </li>
            @empty
                <li>No public prayer requests are available yet.</li>
            @endforelse
        </ul>
        <div class="mt-8">{{ $prayerRequests->links() }}</div>
    </div>
</x-layout>

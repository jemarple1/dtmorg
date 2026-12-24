<x-layout title="Your account">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Your account</h1>
        <hr class="page-rule">
        <p>Track your commitments and manage your prayer requests here. Daily emails still include a private practice link.</p>

        <h2 class="mt-8 text-3xl text-space">Commitments</h2>
        <hr class="page-rule">
        <ul class="plain-list mt-4">
            @forelse ($commitments as $commitment)
                <li>
                    <a href="{{ route('account.commitments.show', $commitment) }}" class="font-display text-2xl">{{ $commitment->mantraDisplayName() }}</a>
                    <p>{{ $commitment->isDailyPractice() ? 'Daily practice' : number_format($commitment->accumulated_count).' of '.number_format($commitment->target_count).' recitations' }} · {{ $commitment->status->label() }}</p>
                    <p class="text-sm text-muted">{{ $commitment->starts_on->format('F j, Y') }} to {{ $commitment->ends_on->format('F j, Y') }}</p>
                </li>
            @empty
                <li>You have no commitments linked to this account yet. <a href="{{ route('dedicate.index') }}">Dedicate your practice</a>.</li>
            @endforelse
        </ul>

        <h2 class="mt-8 text-3xl text-fire">Prayer requests</h2>
        <hr class="page-rule">
        <p><a href="{{ route('prayer-requests.create') }}">Submit a prayer request</a></p>
        <ul class="plain-list mt-4">
            @forelse ($prayerRequests as $prayerRequest)
                <li>
                    <a href="{{ route('account.prayer-requests.edit', $prayerRequest) }}" class="font-display text-2xl">{{ $prayerRequest->dedicationLine() }}</a>
                    <p class="text-sm text-muted">{{ $prayerRequest->status->label() }}</p>
                </li>
            @empty
                <li>You have no prayer requests linked to this account yet.</li>
            @endforelse
        </ul>

        <h2 class="mt-8 text-3xl text-air">Custom practices</h2>
        <hr class="page-rule">
        <p><a href="{{ route('custom-practices.create') }}">Add a custom practice</a></p>
        <ul class="plain-list mt-4">
            @forelse ($customPractices as $practice)
                <li>
                    <a href="{{ route('custom-practices.show', $practice) }}" class="font-display text-2xl">{{ $practice->title }}</a>
                    <p class="text-sm text-muted">{{ $practice->likes_count }} {{ \Illuminate\Support\Str::plural('heart', $practice->likes_count) }}</p>
                </li>
            @empty
                <li>You have not shared a custom practice yet.</li>
            @endforelse
        </ul>
    </div>
</x-layout>

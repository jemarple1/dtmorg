<x-layout :title="'Offered '.$practice->name">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">You offered {{ $practice->name }}</h1>
        <hr class="page-rule">
        <p class="font-display text-2xl text-fire">May this practice benefit all beings.</p>

        @if ($prayerRequests->isEmpty())
            <p class="mt-6">No public prayer requests were waiting today. Your offering has still been recorded.</p>
        @else
            <p class="mt-6">This offering is now recorded under each prayer request:</p>
            <ul class="plain-list mt-4">
                @foreach ($prayerRequests as $prayerRequest)
                    <li>
                        <a href="{{ route('prayer-requests.show', $prayerRequest) }}" class="font-display text-2xl">{{ $prayerRequest->dedicationLine() }}</a>
                        <p>Offered {{ $practice->name }}</p>
                    </li>
                @endforeach
            </ul>
        @endif

        <p class="mt-8">
            <a href="{{ route('prayer-requests.index') }}" class="btn-secondary">See the prayer requests</a>
            <a href="{{ route('dedicate.index') }}" class="btn-quiet">Dedicate another practice</a>
        </p>
    </div>
</x-layout>

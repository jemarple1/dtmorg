<x-layout title="Commitment history">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Practice history</h1>
        <hr class="page-rule">
        @include('commitments.manage.partials.nav')
        <ul class="plain-list mt-6">
            @foreach ($commitment->progressEntries as $entry)
                <li>
                    <p>{{ $commitment->isDailyPractice() ? 'Daily practice dedicated' : number_format($entry->amount).' recitations' }}</p>
                    <p class="text-sm text-muted">{{ $entry->recorded_at->format('F j, Y g:i A') }}</p>
                    @if ($entry->note)<p class="mt-2">{{ $entry->note }}</p>@endif
                </li>
            @endforeach
            @foreach ($commitment->adjustments as $adjustment)
                <li>
                    <p>Correction: {{ number_format($adjustment->previous_total) }} → {{ number_format($adjustment->new_total) }}</p>
                    <p class="text-sm text-muted">{{ $adjustment->created_at->format('F j, Y g:i A') }}</p>
                    <p class="mt-2">{{ $adjustment->reason }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</x-layout>

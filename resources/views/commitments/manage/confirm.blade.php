<x-layout title="Confirm today's practice">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Confirm today's practice</h1>
        <hr class="page-rule">
        <p class="text-center font-display text-3xl font-bold text-space">{{ $commitment->mantraDisplayName() }}</p>
        @if ($commitment->mantra?->transliteration)
            <p class="mt-2 text-center text-2xl font-bold">{{ $commitment->mantra->transliteration }}</p>
        @endif

        <p class="mt-6">{{ number_format($commitment->accumulated_count) }} of {{ number_format($commitment->target_count) }} recitations have been recorded.</p>
        <p class="mt-2">Daily target: {{ number_format($commitment->dailyTarget()) }}</p>

        @if ($commitment->isComplete() || $commitment->status === \App\CommitmentStatus::Cancelled)
            <p class="mt-6">This commitment can no longer receive a daily confirmation.</p>
        @else
            <form method="POST" action="{{ $confirmStoreUrl }}" class="surface mt-8 grid gap-4 px-4 py-5">
                @csrf
                <label class="label" for="amount">How many mantras did you recite?</label>
                <p class="text-sm text-muted">The suggested amount is {{ number_format($suggestedAmount) }}. You may confirm that number or enter a different amount.</p>
                <input class="field" id="amount" type="number" min="1" name="amount" value="{{ old('amount', $suggestedAmount) }}" required>
                @error('amount') <p class="text-sm text-fire">{{ $message }}</p> @enderror
                <button class="btn-primary" type="submit">Confirm this amount</button>
            </form>
        @endif

        <p class="mt-6"><a href="{{ $manageUrl }}">Open your practice page</a></p>
    </div>
</x-layout>

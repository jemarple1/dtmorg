<x-layout title="Dedicate">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Dedicate</h1>
        <hr class="page-rule">
        <p class="text-center font-display text-3xl font-bold text-space">{{ $commitment->mantraDisplayName() }}</p>
        @if ($commitment->mantra?->transliteration)
            <p class="mt-2 text-center text-2xl font-bold">{{ $commitment->mantra->transliteration }}</p>
        @endif

        @if ($confirmedAmount > 0)
            <p class="mt-6 font-display text-2xl text-air">Today’s practice is confirmed.</p>
            @if ($commitment->tracksRecitations())
                <p class="mt-2">{{ number_format($confirmedAmount) }} recitations have been recorded for today. The merit is dedicated toward the prayer requests.</p>
            @else
                <p class="mt-2">Your daily practice has been dedicated toward the prayer requests.</p>
            @endif
        @elseif ($commitment->isComplete() || $commitment->status === \App\CommitmentStatus::Cancelled)
            <p class="mt-6">This commitment can no longer receive a daily dedication.</p>
        @else
            <p class="mt-6">Today’s practice could not be confirmed automatically.</p>
            <form method="POST" action="{{ $confirmStoreUrl }}" class="surface mt-8 grid gap-4 px-4 py-5">
                @csrf
                @if ($commitment->tracksRecitations())
                    <label class="label" for="amount">How many mantras did you recite today?</label>
                    <input class="field" id="amount" type="number" min="1" name="amount" value="{{ old('amount', $suggestedAmount) }}" required>
                    @error('amount') <p class="text-sm text-fire">{{ $message }}</p> @enderror
                @endif
                <button class="btn-primary" type="submit">Dedicate</button>
            </form>
        @endif

        @if ($commitment->tracksRecitations())
            <p class="mt-4">{{ number_format($commitment->accumulated_count) }} of {{ number_format($commitment->target_count) }} recitations have been recorded in total.</p>
        @endif
        <p class="mt-6"><a href="{{ $manageUrl }}">Open your practice page</a></p>
    </div>
</x-layout>

<x-layout title="Your commitment">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <p><a href="{{ route('account') }}">Back to your account</a></p>
        <h1 class="mt-4 text-4xl text-space">{{ $commitment->mantraDisplayName() }}</h1>
        <hr class="page-rule">
        @if ($commitment->tracksRecitations())
            <p>{{ number_format($commitment->accumulated_count) }} of {{ number_format($commitment->target_count) }} recitations</p>
            <div class="progress-track mt-3"><div class="progress-fill" style="width: {{ $commitment->percentComplete() }}%"></div></div>
        @else
            <p>Your entire daily practice. There is no recitation count to keep.</p>
        @endif
        <p class="mt-3">{{ $commitment->starts_on->format('F j, Y') }} to {{ $commitment->ends_on->format('F j, Y') }} · {{ $commitment->status->label() }}</p>
        @if ($commitment->dedication_intention)
            <p class="mt-3">{{ $commitment->dedication_intention }}</p>
        @endif

        @if (! in_array($commitment->status, [\App\CommitmentStatus::Cancelled, \App\CommitmentStatus::Completed], true))
            <h2 class="mt-8 text-3xl text-air">{{ $commitment->isDailyPractice() ? 'Dedicate today’s practice' : 'Record recitations' }}</h2>
            <hr class="page-rule">
            <form method="POST" action="{{ route('account.commitments.progress', $commitment) }}" class="surface mt-4 grid max-w-md gap-4 px-4 py-5">
                @csrf
                @if ($commitment->isDailyPractice())
                    <p>Confirm the practice you already do today.</p>
                    <button class="btn-primary" type="submit">Dedicate</button>
                @else
                    <div>
                        <label class="label" for="amount">How many recitations did you complete?</label>
                        <input class="field" id="amount" type="number" min="1" name="amount" value="{{ old('amount', $commitment->suggestedDailyAmount()) }}" required>
                        @error('amount') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label" for="note">Note <span class="text-muted">(optional)</span></label>
                        <input class="field" id="note" name="note" value="{{ old('note') }}">
                    </div>
                    <button class="btn-primary" type="submit">Confirm recitations</button>
                @endif
            </form>
        @endif
    </div>
</x-layout>

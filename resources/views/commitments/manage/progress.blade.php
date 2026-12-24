<x-layout title="Commitment progress">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Progress</h1>
        <hr class="page-rule">
        @include('commitments.manage.partials.nav')
        @if ($commitment->isDailyPractice())
            <p class="mt-4">Your daily practice is dedicated as a whole. There is no recitation count to track.</p>
            @if ($token)
                <form method="POST" action="{{ route('commitments.progress.store', $token) }}" class="surface mt-8 grid gap-4 px-4 py-5">
                    @csrf
                    <button class="btn-primary" type="submit">Dedicate today’s practice</button>
                </form>
            @endif
        @else
            <p class="mt-4">{{ number_format($commitment->accumulated_count) }} of {{ number_format($commitment->target_count) }} recitations recorded.</p>
            <div class="progress-track mt-4"><div class="progress-fill" style="width: {{ $commitment->percentComplete() }}%"></div></div>

            @if ($token)
                <form method="POST" action="{{ route('commitments.progress.store', $token) }}" class="surface mt-8 grid gap-4 px-4 py-5">
                    @csrf
                    <label class="label" for="amount">How many mantras have you accumulated?</label>
                    <input class="field" id="amount" type="number" min="1" name="amount" required>
                    <button class="btn-primary" type="submit">Add to my total</button>
                </form>

                <form method="POST" action="{{ route('commitments.adjustments.store', $token) }}" class="surface mt-8 grid gap-4 px-4 py-5">
                    @csrf
                    <h2 class="text-2xl text-space">Record a correction</h2>
                    <p class="text-sm text-muted">Corrections are kept in your history rather than silently replacing earlier entries.</p>
                    <input class="field" type="number" min="0" name="new_total" placeholder="Corrected total" required>
                    <input class="field" name="reason" placeholder="Reason for the correction" required>
                    <button class="btn-secondary" type="submit">Save correction</button>
                </form>
            @endif
        @endif
    </div>
</x-layout>

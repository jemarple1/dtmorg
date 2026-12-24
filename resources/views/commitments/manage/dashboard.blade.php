<x-layout title="Your practice">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">{{ $commitment->mantraDisplayName() }}</h1>
        <hr class="page-rule">
        <p>{{ $commitment->starts_on->format('F j, Y') }} – {{ $commitment->ends_on->format('F j, Y') }}</p>

        @if ($token)
            <nav class="mt-4 flex flex-wrap gap-4">
                <a href="{{ route('commitments.manage', $token) }}">Dashboard</a>
                <a href="{{ route('commitments.progress', $token) }}">Progress</a>
                <a href="{{ route('commitments.preferences', $token) }}">Reminders</a>
                <a href="{{ route('commitments.history', $token) }}">History</a>
            </nav>
        @endif

        @if ($commitment->isComplete())
            <p class="mt-6 font-display text-2xl text-air">Your commitment has been fulfilled. May the merit of this practice benefit all sentient beings.</p>
        @endif

        @if ($commitment->tracksRecitations())
            <table class="mt-6 w-full border border-[#c9bda8] bg-[#fbf8f1] text-left">
                <tbody>
                    <tr class="border-b border-[#c9bda8]"><th class="px-3 py-2 font-normal">Accumulated</th><td class="px-3 py-2">{{ number_format($commitment->accumulated_count) }}</td></tr>
                    <tr class="border-b border-[#c9bda8]"><th class="px-3 py-2 font-normal">Commitment</th><td class="px-3 py-2">{{ number_format($commitment->target_count) }}</td></tr>
                    <tr class="border-b border-[#c9bda8]"><th class="px-3 py-2 font-normal">Remaining</th><td class="px-3 py-2">{{ number_format($commitment->remainingCount()) }}</td></tr>
                    <tr><th class="px-3 py-2 font-normal">Daily target</th><td class="px-3 py-2">{{ number_format($commitment->dailyTarget()) }}</td></tr>
                </tbody>
            </table>

            <div class="mt-4">
                <div class="progress-track"><div class="progress-fill" style="width: {{ $commitment->percentComplete() }}%"></div></div>
                <p class="mt-2 text-sm text-muted">{{ $commitment->percentComplete() }}% of this personal commitment</p>
            </div>
        @else
            <p class="mt-6">This is your entire daily practice. Each day we send the prayer list. There is no recitation count or daily amount to keep.</p>
        @endif

        @if ($commitment->receive_prayer_requests)
            <p class="mt-4">
                @if ($commitment->isDailyPractice())
                    Daily emails include the entire prayer list. Dedicate the practice you already do toward those requests.
                @else
                    This commitment is offered toward all prayer requests. Daily emails include the requests for your mantra during this commitment, and every prayer request submitted that day. You can dedicate some or all of your recitations toward them.
                @endif
            </p>
        @endif

        @if ($token && ! $commitment->isComplete() && $commitment->status !== \App\CommitmentStatus::Cancelled)
            <form method="POST" action="{{ route('commitments.progress.store', $token) }}" class="surface mt-8 grid gap-4 px-4 py-5">
                @csrf
                @if ($commitment->isDailyPractice())
                    <h2 class="text-2xl text-space">Dedicate today’s practice</h2>
                    <p class="text-sm text-muted">Confirm the practice you already do today. No recitation count is needed.</p>
                    <input class="field" name="note" placeholder="Optional note">
                    <button class="btn-primary" type="submit">Dedicate</button>
                @else
                    <h2 class="text-2xl text-space">How many mantras have you accumulated?</h2>
                    <p class="text-sm text-muted">Enter the number completed during this practice session. It will be added to your running total.</p>
                    <input class="field" type="number" min="1" name="amount" required>
                    <input class="field" name="note" placeholder="Optional note">
                    @error('amount') <p class="text-sm text-fire">{{ $message }}</p> @enderror
                    <button class="btn-primary" type="submit">Record practice</button>
                @endif
            </form>
        @elseif ($confirmStoreUrl && ! $commitment->isComplete() && $commitment->status !== \App\CommitmentStatus::Cancelled)
            <form method="POST" action="{{ $confirmStoreUrl }}" class="surface mt-8 grid gap-4 px-4 py-5">
                @csrf
                @if ($commitment->isDailyPractice())
                    <h2 class="text-2xl text-space">Dedicate today’s practice</h2>
                    <p class="text-sm text-muted">Confirm the practice you already do today. No recitation count is needed.</p>
                    <button class="btn-primary" type="submit">Dedicate</button>
                @else
                    <h2 class="text-2xl text-space">Dedicate today’s mantras</h2>
                    <p class="text-sm text-muted">The suggested amount is {{ number_format($suggestedAmount) }}. You may keep that number or enter a different amount.</p>
                    <input class="field" type="number" min="1" name="amount" value="{{ old('amount', $suggestedAmount) }}" required>
                    @error('amount') <p class="text-sm text-fire">{{ $message }}</p> @enderror
                    <button class="btn-primary" type="submit">Dedicate</button>
                @endif
            </form>
        @endif

        @if ($token)
            <form method="POST" action="{{ route('commitments.dedicate', $token) }}" class="surface mt-8 grid gap-4 px-4 py-5">
                @csrf
                <h2 class="text-2xl text-space">Dedicate the merit</h2>
                <select class="field" name="prayer_request_id">
                    <option value="">All sentient beings</option>
                    @foreach ($prayerRequests as $prayerRequest)
                        <option value="{{ $prayerRequest->id }}">{{ $prayerRequest->dedicationLine() }}</option>
                    @endforeach
                </select>
                <input type="hidden" name="mantra_id" value="{{ $commitment->mantra_id }}">
                <input type="hidden" name="custom_mantra_name" value="{{ $commitment->custom_mantra_name }}">
                @if ($commitment->tracksRecitations())
                    <input class="field" type="number" min="1" name="recitation_count" value="{{ max(1, $commitment->accumulated_count) }}" required>
                @else
                    <input type="hidden" name="recitation_count" value="1">
                @endif
                <select class="field" name="visibility">
                    <option value="anonymous">Dedicate anonymously</option>
                    <option value="named">Share my name</option>
                </select>
                <input class="field" name="name" placeholder="Name, if sharing">
                <textarea class="field" name="message" rows="2" placeholder="Optional encouraging message"></textarea>
                <button class="btn-secondary" type="submit">Offer this dedication</button>
            </form>
        @endif
    </div>
</x-layout>

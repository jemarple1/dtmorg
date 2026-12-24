<x-layout :title="$prayerRequest->subjectName()" :description="$prayerRequest->dedicationLine()" :image="$prayerRequest->photoUrl()">
    <article class="mx-auto max-w-4xl px-4 py-8">
        <p><a href="{{ route('prayer-requests.index') }}">All prayer requests</a></p>

        @if ($prayerRequest->photoUrl())
            <img src="{{ $prayerRequest->photoUrl() }}" alt="{{ $prayerRequest->subjectName() }}" class="mt-4 max-h-[28rem] w-full object-cover">
        @endif

        <h1 class="mt-4 text-4xl text-space">{{ $prayerRequest->subjectName() }}</h1>
        <hr class="page-rule">
        <p class="font-display text-2xl">{{ $prayerRequest->dedicationLine() }}</p>

        @if ($prayerRequest->hasPersonDetails())
            <div class="person-details mt-4">
                @if ($prayerRequest->passed_on)
                    <p class="person-meta">Passed away {{ $prayerRequest->passed_on->format('F j, Y') }}</p>
                @endif
                @if (filled($prayerRequest->location))
                    <p class="person-meta">{{ $prayerRequest->location }}</p>
                @endif
            </div>
        @endif

        <p class="mt-4 text-sm text-muted">{{ $prayerRequest->created_at->format('F j, Y') }} · Requested by {{ $prayerRequest->attribution() }}</p>

        @if (filled($prayerRequest->description))
            <p class="mt-4">{{ $prayerRequest->description }}</p>
        @endif

        @if ($prayerRequest->mantra_id || $prayerRequest->hasRecitationGoal())
            <p class="mt-2">Requested practice: {{ $prayerRequest->mantraDisplayName() }}@if ($prayerRequest->hasRecitationGoal()) · {{ number_format($prayerRequest->recitation_goal) }} recitations @endif</p>
        @endif

        @if ($prayerRequest->dedication_instructions)
            <p class="mt-4 text-muted">{{ $prayerRequest->dedication_instructions }}</p>
        @endif

        @if ($prayerRequest->hasRecitationGoal())
            <div class="mt-6">
                <p class="font-display text-2xl text-space">{{ number_format($prayerRequest->dedicatedCount()) }} of {{ number_format($prayerRequest->recitation_goal) }} recitations</p>
                <div class="progress-track mt-2" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $prayerRequest->recitation_goal }}" aria-valuenow="{{ min($prayerRequest->dedicatedCount(), $prayerRequest->recitation_goal) }}" aria-label="Progress toward the recitation goal">
                    <div class="progress-fill" style="width: {{ $prayerRequest->goalProgressPercent() }}%"></div>
                </div>
                <p class="mt-2 text-sm text-muted">{{ $prayerRequest->goalProgressPercent() }}% of the goal. These counts are user-reported and are not a verification of merit.</p>
            </div>
        @else
            <p class="mt-4 text-sm text-muted">{{ number_format($prayerRequest->dedicatedCount()) }} {{ \Illuminate\Support\Str::plural('recitation', $prayerRequest->dedicatedCount()) }} {{ $prayerRequest->dedicatedCount() === 1 ? 'has' : 'have' }} been dedicated toward this request. These counts are user-reported and are not a verification of merit.</p>
        @endif

        <x-prayer-request-share :prayer-request="$prayerRequest" />

        <section class="mt-10">
            <h2 class="text-3xl text-air">Practice</h2>
            <hr class="page-rule">
            <div class="notice-prayers">
                @if ($prayerRequest->mantra)
                    <p class="font-display text-xl font-bold text-space">How to practice {{ $prayerRequest->mantraDisplayName() }}</p>
                    @if ($prayerRequest->mantra->transliteration)
                        <p class="mantra-transliteration mt-3">{{ $prayerRequest->mantra->transliteration }}</p>
                    @endif
                    <p class="mt-3">
                        @if ($prayerRequest->mantra->transliteration)
                            Sit quietly, bring {{ $prayerRequest->subjectName() }} and all beings to mind, and recite with a sincere heart. When you finish, dedicate the merit toward this request.
                        @else
                            Bring {{ $prayerRequest->subjectName() }} and all beings to mind, complete this practice, and dedicate the merit toward this request.
                        @endif
                    </p>
                    @if ($prayerRequest->mantra->description)
                        <p class="mt-3">{{ $prayerRequest->mantra->description }}</p>
                    @endif
                    @if ($prayerRequest->mantra->tradition_notes)
                        <p class="mt-3">{{ $prayerRequest->mantra->tradition_notes }}</p>
                    @endif
                    @if ($prayerRequest->mantra->requiresTransmissionNote())
                        <p class="notice-transmission mt-3">This practice may require empowerment, reading transmission, or instruction from a qualified teacher. Please follow the guidance of your lineage.</p>
                    @endif
                @else
                    <p class="font-display text-xl font-bold text-space">Offer any sincere practice</p>
                    <p class="mt-3">No specific practice was requested. Offer the practice you already do. Bring {{ $prayerRequest->subjectName() }} and all beings to mind, complete the practice, and dedicate the merit toward this request.</p>
                @endif
            </div>

            @if ($prayerRequest->mantra)
                <p class="mt-4">
                    <a href="{{ route('dedicate.show', $prayerRequest->mantra) }}">Dedicate {{ $prayerRequest->mantra->name }} toward today’s prayer requests</a>
                </p>
                <p class="mt-2">
                    <a href="{{ route('mantras.show', ['mantra' => $prayerRequest->mantra, 'prayer' => $prayerRequest->slug]) }}">Make a commitment with {{ $prayerRequest->mantra->name }}</a>
                </p>
            @endif

            <form method="POST" action="{{ route('dedications.store', $prayerRequest) }}" class="surface mt-8 grid gap-4 px-4 py-5" x-data="{ visibility: 'anonymous' }">
                @csrf
                <x-honeypot />
                <h2 class="text-2xl text-space">Dedicate Merit</h2>
                <label class="label" for="mantra_id">Practice</label>
                <select class="field" id="mantra_id" name="mantra_id">
                    @foreach ($mantras as $mantra)
                        <option value="{{ $mantra->id }}" @selected($prayerRequest->mantra_id === $mantra->id)>{{ $mantra->name }}</option>
                    @endforeach
                </select>
                <label class="label" for="recitation_count">Number of recitations</label>
                <input class="field" id="recitation_count" type="number" min="1" name="recitation_count" required>
                <label class="label" for="message">Encouraging message <span class="text-muted">(optional)</span></label>
                <textarea class="field" id="message" name="message" rows="3"></textarea>
                <label class="label" for="visibility">Display</label>
                <select class="field" id="visibility" name="visibility" x-model="visibility">
                    <option value="anonymous">Dedicate anonymously</option>
                    <option value="named">Share my name</option>
                </select>
                <input class="field" name="name" placeholder="Name" x-show="visibility === 'named'">
                <button class="btn-primary" type="submit">Record dedication</button>
            </form>
        </section>

        <div class="mt-8">
            @foreach ($prayerRequest->dedications as $dedication)
                <article class="border-t border-[#c9bda8] py-3">
                    <p>{{ $dedication->offeringSummary() }} · {{ $dedication->attribution() }}</p>
                    @if ($dedication->message)<p class="mt-2 text-muted">{{ $dedication->message }}</p>@endif
                </article>
            @endforeach
        </div>
    </article>
</x-layout>

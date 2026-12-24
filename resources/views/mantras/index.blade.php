<x-layout title="Practices" description="Submit your current practice. Receive prayer requests by email each day, then dedicate.">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Practices</h1>
        <hr class="page-rule">
        <p>Submit the practice you are already doing. Each day we email the prayer requests so you can dedicate the merit.</p>
        <p class="mt-3">Website practices are supplied here. Other options are shared by members, ordered by likes, and grouped by whether they may require transmission.</p>

        <x-commitment-practice-flow />

        @foreach (\App\MantraSection::cases() as $section)
            @php($sectionMantras = $sections[$section->value] ?? collect())
            @continue($sectionMantras->isEmpty())
            <section class="section-panel section-{{ $section->value }} mt-8">
                <h2 class="text-3xl">{{ $section->label() }}</h2>
                <p class="mt-2">{{ $section->introduction() }}</p>
                <p class="mt-2 text-sm text-muted">Supplied by this website</p>
                <ul class="mantra-list mt-5">
                    @foreach ($sectionMantras as $mantra)
                        @php($yearlyGoal = $yearlyGoals[$mantra->id])
                        <li>
                            <a href="{{ route('mantras.show', $mantra) }}" class="mantra-name">{{ $mantra->name }}</a>
                            <p class="text-sm text-muted">Supplied by this website</p>
                            @if ($mantra->transliteration)<p class="mantra-transliteration">{{ $mantra->transliteration }}</p>@endif
                            @if ($mantra->source_sutra)<p class="text-sm text-muted">{{ $mantra->source_sutra }}</p>@endif
                            <p>{{ $mantra->description }}</p>
                            @if ($mantra->requiresTransmissionNote())
                                <p class="notice-transmission mt-2">This practice may require transmission from a qualified teacher.</p>
                            @endif
                            <div class="mt-3">
                                <x-yearly-mantra-goal
                                    :accumulated="$yearlyGoal['accumulated']"
                                    :goal="$yearlyGoal['goal']"
                                    :year="$yearlyGoal['year']"
                                    :mantra-name="$mantra->name"
                                    compact
                                />
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        @if ($customMantra)
            @php($yearlyGoal = $yearlyGoals[$customMantra->id])
            <section class="section-panel section-open mt-8">
                <h2 class="text-3xl">Another practice</h2>
                <p class="mt-2">If your mantra or text is not listed, you may still make a commitment. You may use whatever text you practice regularly. If that practice requires transmission, please follow the guidance of your teacher.</p>
                <p class="mt-2 text-sm text-muted">Supplied by this website</p>
                <p class="mt-5"><a href="{{ route('mantras.show', $customMantra) }}" class="mantra-name">{{ $customMantra->name }}</a></p>
                <p class="text-center">{{ $customMantra->description }}</p>
                <div class="mt-3">
                    <x-yearly-mantra-goal
                        :accumulated="$yearlyGoal['accumulated']"
                        :goal="$yearlyGoal['goal']"
                        :year="$yearlyGoal['year']"
                        :mantra-name="$customMantra->name"
                        compact
                    />
                </div>
            </section>
        @endif

        <section class="section-panel section-open mt-8">
            <h2 class="text-3xl">User-generated practices open to all</h2>
            <p class="mt-2">Shared by members. Ordered by likes. Anyone may heart a practice without signing in.</p>
            <ul class="mantra-list mt-5">
                @forelse ($openUserPractices as $practice)
                    <li>
                        <a href="{{ $practice->mantra ? route('mantras.show', $practice->mantra) : route('custom-practices.show', $practice) }}" class="mantra-name">{{ $practice->title }}</a>
                        @if ($practice->practice_text)<p class="mantra-transliteration">{{ $practice->practice_text }}</p>@endif
                        <p>{{ $practice->description }}</p>
                        <p class="text-sm text-muted">{{ $practice->likes_count }} {{ \Illuminate\Support\Str::plural('heart', $practice->likes_count) }}</p>
                    </li>
                @empty
                    <li>No open user-generated practices have been shared yet.</li>
                @endforelse
            </ul>
        </section>

        <section class="section-panel section-transmission mt-8">
            <h2 class="text-3xl">User-generated practices that may require transmission</h2>
            <p class="mt-2">Shared by members. Ordered by likes. Follow the guidance of a qualified teacher.</p>
            <ul class="mantra-list mt-5">
                @forelse ($transmissionUserPractices as $practice)
                    <li>
                        <a href="{{ $practice->mantra ? route('mantras.show', $practice->mantra) : route('custom-practices.show', $practice) }}" class="mantra-name">{{ $practice->title }}</a>
                        @if ($practice->practice_text)<p class="mantra-transliteration">{{ $practice->practice_text }}</p>@endif
                        <p>{{ $practice->description }}</p>
                        <p class="notice-transmission mt-2">This practice may require transmission from a qualified teacher.</p>
                        <p class="text-sm text-muted">{{ $practice->likes_count }} {{ \Illuminate\Support\Str::plural('heart', $practice->likes_count) }}</p>
                    </li>
                @empty
                    <li>No transmission practices have been shared yet.</li>
                @endforelse
            </ul>
        </section>

        <p class="mt-8">Signed-in members may <a href="{{ route('custom-practices.create') }}">share a practice</a>. Anyone may heart those practices without signing in.</p>
        <p class="mt-4 text-sm text-muted">This community is non-sectarian and open to all within the Vajrayana tradition.</p>
    </div>
</x-layout>

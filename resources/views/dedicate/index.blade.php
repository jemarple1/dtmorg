<x-layout title="Dedicate Your Practice" description="Dedicate your daily practice, foundational practices, offerings, and mantras toward the prayer requests.">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Dedicate Your Practice</h1>
        <hr class="page-rule">
        <p>Choose a practice, read today’s prayer requests, and dedicate the merit. The daily practice list is the main path: add your name and email, and we will send the entire prayer list each day.</p>

        @if ($dailyPractice)
            <section class="daily-practice-card mt-8">
                <p class="text-sm text-muted">Largest and most popular</p>
                <h2 class="mt-2 text-4xl text-space">{{ $dailyPractice->name }}</h2>
                <p class="mt-3">{{ $dailyPractice->description }}</p>
                <p class="mt-4">
                    <a href="{{ route('dedicate.show', $dailyPractice) }}" class="btn-primary">Dedicate your daily practice</a>
                </p>
            </section>
        @endif

        <section class="section-panel section-open mt-8">
            <h2 class="text-3xl">Foundational practices</h2>
            <p class="mt-2">Refuge, bodhicitta, tonglen, and other practices that establish the path. Click a practice to dedicate it toward today’s prayer requests.</p>
            <ul class="mantra-list mt-5">
                @forelse ($foundationalPractices as $practice)
                    <li>
                        <a href="{{ route('dedicate.show', $practice) }}" class="mantra-name">{{ $practice->name }}</a>
                        <p>{{ $practice->description }}</p>
                    </li>
                @empty
                    <li>Foundational practices will appear here when they are published.</li>
                @endforelse
            </ul>
        </section>

        <section class="section-panel section-dharani mt-8">
            <h2 class="text-3xl">Offering practices</h2>
            <p class="mt-2">Lamps, prayer flags, sang, incense, and other offerings made for the benefit of beings.</p>
            <ul class="mantra-list mt-5">
                @forelse ($offeringPractices as $practice)
                    <li>
                        <a href="{{ route('dedicate.show', $practice) }}" class="mantra-name">{{ $practice->name }}</a>
                        <p>{{ $practice->description }}</p>
                    </li>
                @empty
                    <li>Offering practices will appear here when they are published.</li>
                @endforelse
            </ul>
        </section>

        <section class="mt-10">
            <h2 class="text-3xl text-space">Mantras and community practices</h2>
            <hr class="page-rule">
            <p>Website mantras are supplied here. Community additions are shared by members and ordered by likes.</p>

            @foreach (\App\MantraSection::cases() as $section)
                @php($sectionMantras = $sections[$section->value] ?? collect())
                @continue($sectionMantras->isEmpty())
                <section class="section-panel section-{{ $section->value }} mt-8">
                    <h3 class="text-3xl">{{ $section->label() }}</h3>
                    <p class="mt-2">{{ $section->introduction() }}</p>
                    <p class="mt-2 text-sm text-muted">Supplied by this website</p>
                    <ul class="mantra-list mt-5">
                        @foreach ($sectionMantras as $mantra)
                            @php($yearlyGoal = $yearlyGoals[$mantra->id] ?? null)
                            <li>
                                <a href="{{ route('dedicate.show', $mantra) }}" class="mantra-name">{{ $mantra->name }}</a>
                                <p class="text-sm text-muted">Supplied by this website</p>
                                @if ($mantra->transliteration)<p class="mantra-transliteration">{{ $mantra->transliteration }}</p>@endif
                                @if ($mantra->source_sutra)<p class="text-sm text-muted">{{ $mantra->source_sutra }}</p>@endif
                                <p>{{ $mantra->description }}</p>
                                @if ($mantra->requiresTransmissionNote())
                                    <p class="notice-transmission mt-2">This practice may require transmission from a qualified teacher.</p>
                                @endif
                                @if ($yearlyGoal)
                                    <div class="mt-3">
                                        <x-yearly-mantra-goal
                                            :accumulated="$yearlyGoal['accumulated']"
                                            :goal="$yearlyGoal['goal']"
                                            :year="$yearlyGoal['year']"
                                            :mantra-name="$mantra->name"
                                            compact
                                        />
                                    </div>
                                @endif
                                <p class="mt-3 text-center"><a href="{{ route('mantras.show', $mantra) }}">Practice details and commitment</a></p>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach

            @if ($customMantra)
                @php($yearlyGoal = $yearlyGoals[$customMantra->id] ?? null)
                <section class="section-panel section-open mt-8">
                    <h3 class="text-3xl">Another practice</h3>
                    <p class="mt-2">If your mantra or text is not listed, you may still dedicate it. You may use whatever text you practice regularly.</p>
                    <p class="mt-5"><a href="{{ route('dedicate.show', $customMantra) }}" class="mantra-name">{{ $customMantra->name }}</a></p>
                    <p class="text-center">{{ $customMantra->description }}</p>
                    @if ($yearlyGoal)
                        <div class="mt-3">
                            <x-yearly-mantra-goal
                                :accumulated="$yearlyGoal['accumulated']"
                                :goal="$yearlyGoal['goal']"
                                :year="$yearlyGoal['year']"
                                :mantra-name="$customMantra->name"
                                compact
                            />
                        </div>
                    @endif
                </section>
            @endif

            <section class="section-panel section-open mt-8">
                <h3 class="text-3xl">User-generated practices open to all</h3>
                <p class="mt-2">Shared by members. Ordered by likes. Anyone may heart a practice without signing in.</p>
                <ul class="mantra-list mt-5">
                    @forelse ($openUserPractices as $practice)
                        <li>
                            <a href="{{ $practice->mantra ? route('dedicate.show', $practice->mantra) : route('custom-practices.show', $practice) }}" class="mantra-name">{{ $practice->title }}</a>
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
                <h3 class="text-3xl">User-generated practices that may require transmission</h3>
                <p class="mt-2">Shared by members. Ordered by likes. Follow the guidance of a qualified teacher.</p>
                <ul class="mantra-list mt-5">
                    @forelse ($transmissionUserPractices as $practice)
                        <li>
                            <a href="{{ $practice->mantra ? route('dedicate.show', $practice->mantra) : route('custom-practices.show', $practice) }}" class="mantra-name">{{ $practice->title }}</a>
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
        </section>

        <p class="mt-8">Signed-in members may <a href="{{ route('custom-practices.create') }}">share a practice</a>. Anyone may heart those practices without signing in.</p>
        <p class="mt-4 text-sm text-muted">This community is non-sectarian and open to all within the Vajrayana tradition.</p>
    </div>
</x-layout>

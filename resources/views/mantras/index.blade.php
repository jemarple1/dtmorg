<x-layout title="Mantras" description="Core sutric dhāraṇīs open to all, and other practices that may require transmission.">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Mantras</h1>
        <hr class="page-rule">
        <p>This community is non-sectarian and open to all within the Vajrayana tradition. Mantra practices are taken from the sutras primarily, but one can use whatever text one practices regularly.</p>
        <p class="mt-3">Choose a practice to read about it and make a commitment. A commitment on a mantra page is offered toward all prayer requests.</p>

        <x-commitment-practice-flow />

        @foreach (\App\MantraSection::cases() as $section)
            @php($sectionMantras = $sections[$section->value] ?? collect())
            @continue($sectionMantras->isEmpty())
            <section class="section-panel section-{{ $section->value }} mt-8">
                <h2 class="text-3xl">{{ $section->label() }}</h2>
                <p class="mt-2">{{ $section->introduction() }}</p>
                <ul class="mantra-list mt-5">
                    @foreach ($sectionMantras as $mantra)
                        @php($yearlyGoal = $yearlyGoals[$mantra->id])
                        <li>
                            <a href="{{ route('mantras.show', $mantra) }}" class="mantra-name">{{ $mantra->name }}</a>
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

        <p class="mt-8">Signed-in members may also <a href="{{ route('custom-practices.index') }}">share a custom commitment practice</a>. Anyone may heart those practices without signing in.</p>
    </div>
</x-layout>

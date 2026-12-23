<x-layout title="Dedicate the Merit" description="A non-sectarian Vajrayana community for mantra accumulation and dedication of merit. Open to all.">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space md:text-5xl">Dedicate the Merit</h1>
        <p class="mt-2 font-display text-2xl text-fire">An offering of practice for the benefit of all beings.</p>
        <hr class="page-rule">
        <p class="max-w-3xl">
            This community is non-sectarian and open to all within the Vajrayana tradition. Mantra practices are taken from the sutras primarily, but one can use whatever text one practices regularly.
        </p>
        <p class="mt-4">
            Make a commitment to accumulate mantras, dedicate the merit of your practice, and join a community of people offering their prayers and aspirations for the well-being of others.
        </p>
        <p class="mt-4">
            Choose a mantra and make your commitment on that page. The commitment is offered toward all prayer requests. A daily email then brings the prayer request list so you can dedicate the merit, and you confirm that you did so.
        </p>
        <p class="mt-5">
            <a href="{{ route('mantras.index') }}" class="btn-primary">Choose a mantra</a>
            <a href="{{ route('prayer-requests.create') }}" class="btn-secondary ml-2">Submit a Prayer Request</a>
        </p>

        <x-commitment-practice-flow />

        <h2 class="mt-10 text-3xl text-space">This year’s mantra goals</h2>
        <hr class="page-rule">
        <p>Each mantra has a shared community goal for the year. These figures are an offering, not a ranking.</p>
        <ul class="plain-list mt-4">
            @forelse ($mantras as $mantra)
                @php($yearlyGoal = $yearlyGoals[$mantra->id])
                <li>
                    <a href="{{ route('mantras.show', $mantra) }}" class="font-display text-2xl">{{ $mantra->name }}</a>
                    <div class="mt-2">
                        <x-yearly-mantra-goal
                            :accumulated="$yearlyGoal['accumulated']"
                            :goal="$yearlyGoal['goal']"
                            :year="$yearlyGoal['year']"
                            :mantra-name="$mantra->name"
                            compact
                        />
                    </div>
                </li>
            @empty
                <li>Mantra goals will appear here when practices are published.</li>
            @endforelse
        </ul>

        <h2 class="mt-10 text-3xl text-earth">Collective Accumulation</h2>

        <hr class="page-rule">
        <p>A record of practice offered by this community. These figures are not a ranking.</p>
        <table class="stats-table mt-4 w-full border border-[#c4962c] bg-[#fffdf8] text-left">
            <tbody>
                <tr class="border-b border-[#c9bda8]"><th class="px-3 py-2 font-normal">Mantras accumulated</th><td class="px-3 py-2">{{ number_format($stats['mantras']) }}</td></tr>
                <tr class="border-b border-[#c9bda8]"><th class="px-3 py-2 font-normal">Active commitments</th><td class="px-3 py-2">{{ number_format($stats['active']) }}</td></tr>
                <tr class="border-b border-[#c9bda8]"><th class="px-3 py-2 font-normal">Prayer requests received</th><td class="px-3 py-2">{{ number_format($stats['prayers']) }}</td></tr>
                <tr><th class="px-3 py-2 font-normal">Completed commitments</th><td class="px-3 py-2">{{ number_format($stats['completed']) }}</td></tr>
            </tbody>
        </table>

        <h2 class="mt-10 text-3xl text-fire">Prayer Requests</h2>
        <hr class="page-rule">
        <p>A prayer request can be many things: a loved one who is sick or dying, one’s own development, a project, or another sincere intention. <a href="{{ route('prayer-requests.index') }}">View all prayer requests</a></p>
        <ul class="plain-list mt-4">
            @forelse ($prayerRequests as $prayerRequest)
                <li>
                    <a href="{{ route('prayer-requests.show', $prayerRequest) }}" class="font-display text-2xl">{{ $prayerRequest->title }}</a>
                    @if ($prayerRequest->hasPersonDetails())
                        <p class="mt-1">
                            @if (filled($prayerRequest->person_name)){{ $prayerRequest->person_name }}@endif
                            @if ($prayerRequest->passed_on) · Passed away {{ $prayerRequest->passed_on->format('F j, Y') }}@endif
                            @if (filled($prayerRequest->location)) · {{ $prayerRequest->location }}@endif
                        </p>
                    @endif
                    <p>{{ \Illuminate\Support\Str::limit($prayerRequest->description, 160) }}</p>
                    <p class="text-sm text-muted">{{ $prayerRequest->intention->label() }} · {{ $prayerRequest->mantraDisplayName() }} · {{ $prayerRequest->created_at->format('F j, Y') }} · {{ $prayerRequest->attribution() }}</p>
                    @if ($prayerRequest->hasRecitationGoal())
                        <p class="text-sm text-muted">{{ number_format($prayerRequest->dedicatedCount()) }} of {{ number_format($prayerRequest->recitation_goal) }} recitations</p>
                        <div class="progress-track mt-2"><div class="progress-fill" style="width: {{ $prayerRequest->goalProgressPercent() }}%"></div></div>
                    @endif
                    <p><a href="{{ route('prayer-requests.show', $prayerRequest) }}">Dedicate practice toward this request</a></p>
                </li>
            @empty
                <li>No public prayer requests are waiting at this time.</li>
            @endforelse
        </ul>

        <h2 class="mt-10 text-3xl text-air">Custom practices</h2>
        <hr class="page-rule">
        <p>Members may share a custom commitment practice. Anyone may heart a practice without signing in. <a href="{{ route('custom-practices.index') }}">View custom practices</a></p>
        <ul class="plain-list mt-4">
            @forelse ($customPractices as $practice)
                <li>
                    <a href="{{ route('custom-practices.show', $practice) }}" class="font-display text-2xl">{{ $practice->title }}</a>
                    <p>{{ \Illuminate\Support\Str::limit($practice->description, 180) }}</p>
                    <p class="text-sm text-muted">{{ $practice->likes_count }} {{ \Illuminate\Support\Str::plural('heart', $practice->likes_count) }}</p>
                </li>
            @empty
                <li>Custom practices will appear here when members share them.</li>
            @endforelse
        </ul>

        <h2 class="mt-10 text-3xl text-air">Community Updates</h2>
        <hr class="page-rule">
        <p><a href="{{ route('community-updates.index') }}">All community updates</a></p>
        <ul class="plain-list mt-4">
            @forelse ($updates as $post)
                <li>
                    <span class="text-sm text-muted">{{ $post->published_at?->format('F j, Y') }}</span>
                    <p><a href="{{ route('community-updates.show', $post) }}" class="font-display text-2xl">{{ $post->title }}</a></p>
                    <p>{{ \Illuminate\Support\Str::limit($post->content, 220) }}</p>
                </li>
            @empty
                <li>Community notes will appear here when they are published.</li>
            @endforelse
        </ul>

        <h2 class="mt-10 text-3xl text-space">Dedication</h2>
        <hr class="page-rule">
        <blockquote class="font-display text-2xl leading-relaxed text-space">
            {{ $dedicationStatement }}
        </blockquote>
    </div>

    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'Dedicate the Merit',
            'url' => url('/'),
            'description' => 'A non-sectarian Vajrayana community for mantra accumulation and dedication of merit.',
        ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
    </script>
</x-layout>

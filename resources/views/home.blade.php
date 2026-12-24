<x-layout title="Dedicate the Merit" description="Prayer requests come first. Submit your practice, receive the requests by email each day, and dedicate the merit.">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-3xl text-fire">Prayer requests</h1>
        <hr class="page-rule">
        <p>A request may be for a loved one, your own path, a project, or another sincere intention. <a href="{{ route('prayer-requests.index') }}">See all prayer requests</a></p>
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
        <p class="mt-5">
            <a href="{{ route('prayer-requests.create') }}" class="btn-secondary">Submit a prayer request</a>
        </p>

        <h2 class="mt-10 text-3xl text-space">Dedicate Your Practice</h2>
        <hr class="page-rule">
        <p>After the prayer requests, dedicate a practice. The daily list is the main path. Then come foundational practices, offerings, and mantras.</p>

        @if ($dailyPractice)
            <section class="daily-practice-card mt-6">
                <p class="text-sm text-muted">Largest and most popular</p>
                <h3 class="mt-2 text-3xl text-space">{{ $dailyPractice->name }}</h3>
                <p class="mt-3">{{ $dailyPractice->description }}</p>
                <p class="mt-4">
                    <a href="{{ route('dedicate.show', $dailyPractice) }}" class="btn-primary">Dedicate your daily practice</a>
                </p>
            </section>
        @endif

        <h3 class="mt-8 text-2xl text-space">Foundational practices</h3>
        <ul class="plain-list mt-4">
            @foreach ($foundationalPractices as $practice)
                <li>
                    <a href="{{ route('dedicate.show', $practice) }}" class="font-display text-2xl">{{ $practice->name }}</a>
                    <p>{{ $practice->description }}</p>
                </li>
            @endforeach
        </ul>

        <h3 class="mt-8 text-2xl text-space">Offering practices</h3>
        <ul class="plain-list mt-4">
            @foreach ($offeringPractices as $practice)
                <li>
                    <a href="{{ route('dedicate.show', $practice) }}" class="font-display text-2xl">{{ $practice->name }}</a>
                    <p>{{ $practice->description }}</p>
                </li>
            @endforeach
        </ul>

        <h3 class="mt-8 text-2xl text-space">Mantras and community practices</h3>
        <p class="mt-2"><a href="{{ route('dedicate.index') }}">See all practices to dedicate</a></p>
        <ul class="plain-list mt-4">
            @forelse ($mantras as $mantra)
                @php($yearlyGoal = $yearlyGoals[$mantra->id])
                <li>
                    <a href="{{ route('dedicate.show', $mantra) }}" class="font-display text-2xl">{{ $mantra->name }}</a>
                    <p class="text-sm text-muted">Supplied by this website</p>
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
                <li>Mantras will appear here when they are published.</li>
            @endforelse
        </ul>

        <h2 class="mt-10 text-3xl text-earth">Community totals</h2>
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

        <h2 class="mt-10 text-3xl text-air">User-generated practices</h2>
        <hr class="page-rule">
        <p>Members share these practices. They are ordered by likes. <a href="{{ route('custom-practices.index') }}">View all user-generated practices</a></p>
        <h3 class="mt-6 text-2xl text-space">Open to all</h3>
        <ul class="plain-list mt-4">
            @forelse ($openUserPractices as $practice)
                <li>
                    <a href="{{ $practice->mantra ? route('dedicate.show', $practice->mantra) : route('custom-practices.show', $practice) }}" class="font-display text-2xl">{{ $practice->title }}</a>
                    <p>{{ \Illuminate\Support\Str::limit($practice->description, 180) }}</p>
                    <p class="text-sm text-muted">{{ $practice->likes_count }} {{ \Illuminate\Support\Str::plural('heart', $practice->likes_count) }}</p>
                </li>
            @empty
                <li>No open user-generated practices have been shared yet.</li>
            @endforelse
        </ul>
        <h3 class="mt-6 text-2xl text-space">May require transmission</h3>
        <ul class="plain-list mt-4">
            @forelse ($transmissionUserPractices as $practice)
                <li>
                    <a href="{{ $practice->mantra ? route('dedicate.show', $practice->mantra) : route('custom-practices.show', $practice) }}" class="font-display text-2xl">{{ $practice->title }}</a>
                    <p>{{ \Illuminate\Support\Str::limit($practice->description, 180) }}</p>
                    <p class="text-sm text-muted">{{ $practice->likes_count }} {{ \Illuminate\Support\Str::plural('heart', $practice->likes_count) }} · May require transmission</p>
                </li>
            @empty
                <li>No transmission practices have been shared yet.</li>
            @endforelse
        </ul>

        <h2 class="mt-10 text-3xl text-air">Community updates</h2>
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
        <p class="mt-6 text-sm text-muted">This community is non-sectarian and open to all within the Vajrayana tradition. Practices come from the sutras first. You may use the text you already practice.</p>
    </div>

    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'Dedicate the Merit',
            'url' => url('/'),
            'description' => 'Prayer requests come first. Submit your practice, receive the requests by email each day, and dedicate the merit.',
        ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
    </script>
</x-layout>

<x-layout :title="$mantra->name" :description="$mantra->description">
    <article class="mx-auto max-w-4xl px-4 py-8">
        <p><a href="{{ route('dedicate.index') }}">Dedicate Your Practice</a></p>
        <p class="mt-3"><a href="{{ route('dedicate.show', $mantra) }}" class="btn-primary">Dedicate this practice toward today’s prayer requests</a></p>
        <h1 class="mantra-heading mt-4">{{ $mantra->name }}</h1>
        @if ($mantra->is_website_supplied)
            <p class="mt-2 text-sm text-muted">Supplied by this website</p>
        @elseif ($mantra->custom_practice_id)
            <p class="mt-2 text-sm text-muted">User-generated practice</p>
        @endif
        @if ($mantra->transliteration)
            <p class="mantra-transliteration mt-3">{{ $mantra->transliteration }}</p>
        @endif
        <hr class="page-rule">
        @if ($mantra->image_path)
            <img src="{{ asset('storage/'.$mantra->image_path) }}" alt="" class="mt-4 max-h-80 w-full object-cover">
        @endif
        @if ($mantra->source_sutra)
            <p class="mt-4"><strong>Source sutra:</strong> {{ $mantra->source_sutra }}</p>
        @endif
        <p class="mt-4">{{ $mantra->description }}</p>
        @if ($mantra->tradition_notes)
            <p class="mt-4">{{ $mantra->tradition_notes }}</p>
        @endif
        @if ($mantra->reference_url)
            <p class="mt-4"><a href="{{ $mantra->reference_url }}" rel="noopener noreferrer">Read more about this practice</a></p>
        @endif
        @if ($mantra->requiresTransmissionNote())
            <p class="notice-transmission mt-4">This practice may require empowerment, reading transmission, or instruction from a qualified teacher. Please follow the guidance of your lineage. A recorded video is not a substitute for that transmission.</p>
        @endif
        @if ($mantra->youtubeVideoId())
            <h2 class="mt-8 text-3xl text-space">Video</h2>
            <hr class="page-rule">
            <p>A related video is offered below. Please still follow the guidance of a qualified teacher if this practice requires transmission.</p>
            <div class="youtube-embed mt-4">
                <iframe
                    src="https://www.youtube-nocookie.com/embed/{{ $mantra->youtubeVideoId() }}"
                    title="{{ $mantra->name }} video"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    loading="lazy"
                ></iframe>
            </div>
            <p class="mt-3"><a href="{{ $mantra->youtube_url }}" rel="noopener noreferrer">Watch on YouTube</a></p>
        @endif

        <div class="mt-8">
            <x-yearly-mantra-goal
                :accumulated="$yearlyGoal['accumulated']"
                :goal="$yearlyGoal['goal']"
                :year="$yearlyGoal['year']"
                :mantra-name="$mantra->name"
            />
        </div>

        <x-commitment-practice-flow :mantra-name="$mantra->name" />

        <h2 class="mt-10 text-3xl text-air">Submit your commitment</h2>
        <hr class="page-rule">
        <p>Already practicing {{ $mantra->name }}? Submit that commitment here. No account is required. Each day we will email the prayer requests. Click Dedicate in that email to confirm today’s mantras.</p>
        @if ($prayerRequest)
            <p class="mt-3">You arrived from this prayer request: {{ $prayerRequest->dedicationLine() }}. The commitment itself is still offered toward all prayer requests. You may dedicate recitations toward this request as part of that wider offering.</p>
        @endif

        @include('commitments.partials.form', ['mantra' => $mantra, 'prayerRequest' => $prayerRequest])
    </article>
</x-layout>

<x-layout :title="$practice->title" :description="$practice->description">
    <article class="mx-auto max-w-4xl px-4 py-8">
        <p><a href="{{ route('custom-practices.index') }}">All user-generated practices</a></p>
        <h1 class="mt-4 text-4xl text-space">{{ $practice->title }}</h1>
        <hr class="page-rule">
        <p>{{ $practice->description }}</p>
        @if ($practice->requires_transmission)
            <p class="notice-transmission mt-4">This practice may require transmission from a qualified teacher.</p>
        @endif
        @if ($practice->mantra)
            <p class="mt-4"><a href="{{ route('dedicate.show', $practice->mantra) }}" class="btn-primary">Dedicate this practice</a></p>
            <p class="mt-3"><a href="{{ route('mantras.show', $practice->mantra) }}">Submit a commitment</a></p>
        @endif
        @if ($practice->practice_text)
            <p class="mantra-transliteration mt-4">{{ $practice->practice_text }}</p>
        @endif
        <p class="mt-4">
            <form method="POST" action="{{ route('custom-practices.like', $practice) }}" class="inline">
                @csrf
                <button type="submit" class="heart-button {{ $practice->liked_by_visitor ? 'is-liked' : '' }}">
                    ♥ {{ $practice->likes_count }}
                </button>
            </form>
        </p>
        <p class="mt-4 text-sm text-muted">Anyone may heart this practice without signing in.</p>
    </article>
</x-layout>

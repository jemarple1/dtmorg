<x-layout :title="$post->title" :description="\Illuminate\Support\Str::limit($post->content, 150)">
    <article class="mx-auto max-w-4xl px-4 py-8">
        <p><a href="{{ route('community-updates.index') }}">All community updates</a></p>
        <p class="mt-3 text-sm text-muted">{{ $post->published_at?->format('F j, Y') }}</p>
        <h1 class="mt-2 text-4xl text-space">{{ $post->title }}</h1>
        <hr class="page-rule">
        @if ($post->image_path)
            <img src="{{ asset('storage/'.$post->image_path) }}" alt="" class="mt-4 w-full object-cover">
        @endif
        <div class="mt-4 whitespace-pre-line">{{ $post->content }}</div>
        @if ($post->external_url)
            <p class="mt-6"><a href="{{ $post->external_url }}" class="btn-secondary" rel="noopener noreferrer">Continue reading</a></p>
        @endif
    </article>
</x-layout>

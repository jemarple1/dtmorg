<x-layout title="Community Updates">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Community Updates</h1>
        <hr class="page-rule">
        <p>This community is non-sectarian and open to all within the Vajrayana tradition. Mantra practices are taken from the sutras primarily, but one can use whatever text one practices regularly.</p>
        <ul class="plain-list mt-6">
            @forelse ($posts as $post)
                <li>
                    <p class="text-sm text-muted">{{ $post->published_at?->format('F j, Y') }}</p>
                    <p><a href="{{ route('community-updates.show', $post) }}" class="font-display text-2xl">{{ $post->title }}</a></p>
                    <p>{{ \Illuminate\Support\Str::limit($post->content, 240) }}</p>
                </li>
            @empty
                <li>No updates have been published yet.</li>
            @endforelse
        </ul>
        <div class="mt-8">{{ $posts->links() }}</div>
    </div>
</x-layout>

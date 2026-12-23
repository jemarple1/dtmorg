<x-admin-layout title="Preview">
    <article class="max-w-3xl">
        <p class="text-sm text-muted">Preview · {{ $post->status->label() }}</p>
        <h1 class="mt-3 text-4xl text-space">{{ $post->title }}</h1>
        <div class="mt-6 whitespace-pre-line leading-8">{{ $post->content }}</div>
    </article>
</x-admin-layout>

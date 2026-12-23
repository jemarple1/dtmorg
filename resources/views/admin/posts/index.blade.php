<x-admin-layout title="Social queue">
    <div class="flex items-center justify-between">
        <h1 class="text-4xl text-space">Social media queue</h1>
        <a href="{{ route('admin.posts.create') }}" class="btn-primary">New post</a>
    </div>
    <p class="mt-3 text-sm text-muted">Website publishing works independently. External platforms are recorded as not configured until an integration confirms publication.</p>
    @if ($queued->isNotEmpty())
        <form method="POST" action="{{ route('admin.posts.reorder') }}" class="surface mt-6 px-5 py-4">
            @csrf
            <p class="mb-3 text-sm">Queued order</p>
            @foreach ($queued as $item)
                <input type="hidden" name="order[]" value="{{ $item->id }}">
                <p>{{ $item->queue_position }}. {{ $item->title }}</p>
            @endforeach
        </form>
    @endif
    <div class="mt-8 grid gap-4">
        @foreach ($posts as $post)
            <article class="surface px-5 py-4">
                <h2 class="text-2xl">{{ $post->title }}</h2>
                <p class="text-sm text-muted">{{ $post->status->label() }}</p>
                <div class="mt-3 flex gap-3 text-sm">
                    <a href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                    <a href="{{ route('admin.posts.preview', $post) }}">Preview</a>
                    @if ($post->status === \App\SocialPostStatus::Draft)
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">@csrf @method('DELETE')<button>Delete draft</button></form>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-6">{{ $posts->links() }}</div>
</x-admin-layout>

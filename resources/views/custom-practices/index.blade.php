<x-layout title="Custom practices" description="Custom commitment practices shared by members. Anyone may heart a practice without signing in.">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Custom practices</h1>
        <hr class="page-rule">
        <p>Members may share a custom commitment practice. Anyone may heart a practice without signing in. You may use whatever text you practice regularly.</p>
        @auth
            <p class="mt-3"><a href="{{ route('custom-practices.create') }}" class="btn-primary">Add a custom practice</a></p>
        @else
            <p class="mt-3"><a href="{{ route('login') }}">Sign in</a> to add a custom practice.</p>
        @endauth
        <ul class="plain-list mt-6">
            @forelse ($practices as $practice)
                <li>
                    <a href="{{ route('custom-practices.show', $practice) }}" class="font-display text-2xl">{{ $practice->title }}</a>
                    <p>{{ \Illuminate\Support\Str::limit($practice->description, 220) }}</p>
                    <p class="mt-2">
                        <form method="POST" action="{{ route('custom-practices.like', $practice) }}" class="inline">
                            @csrf
                            <button type="submit" class="heart-button {{ $practice->liked_by_visitor ? 'is-liked' : '' }}">
                                ♥ {{ $practice->likes_count }}
                            </button>
                        </form>
                    </p>
                </li>
            @empty
                <li>No custom practices have been shared yet.</li>
            @endforelse
        </ul>
        <div class="mt-8">{{ $practices->links() }}</div>
    </div>
</x-layout>

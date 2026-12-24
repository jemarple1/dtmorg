<x-layout title="User-generated practices" description="Practices shared by members, ordered by likes and grouped by whether they may require transmission.">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">User-generated practices</h1>
        <hr class="page-rule">
        <p>Members share these practices. They are ordered by likes. Anyone may heart a practice without signing in.</p>
        @auth
            <p class="mt-3"><a href="{{ route('custom-practices.create') }}" class="btn-primary">Add a practice</a></p>
        @else
            <p class="mt-3"><a href="{{ route('login') }}">Sign in</a> to add a practice.</p>
        @endauth

        <h2 class="mt-8 text-3xl text-space">Open to all</h2>
        <ul class="plain-list mt-4">
            @forelse ($openPractices as $practice)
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
                <li>No open user-generated practices have been shared yet.</li>
            @endforelse
        </ul>

        <h2 class="mt-8 text-3xl text-space">May require transmission</h2>
        <ul class="plain-list mt-4">
            @forelse ($transmissionPractices as $practice)
                <li>
                    <a href="{{ route('custom-practices.show', $practice) }}" class="font-display text-2xl">{{ $practice->title }}</a>
                    <p>{{ \Illuminate\Support\Str::limit($practice->description, 220) }}</p>
                    <p class="notice-transmission mt-2">This practice may require transmission from a qualified teacher.</p>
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
                <li>No transmission practices have been shared yet.</li>
            @endforelse
        </ul>
    </div>
</x-layout>

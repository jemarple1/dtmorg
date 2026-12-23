<x-admin-layout title="Prayer requests">
    <h1 class="text-4xl text-space">Prayer request moderation</h1>
    <div class="mt-6 flex flex-wrap gap-3 text-sm">
        @foreach (['pending','approved','rejected','archived','fulfilled','all'] as $filter)
            <a href="{{ route('admin.prayer-requests.index', ['status' => $filter]) }}" class="{{ $status === $filter ? 'text-fire' : '' }}">{{ ucfirst($filter) }}</a>
        @endforeach
    </div>
    <div class="mt-8 grid gap-4">
        @foreach ($prayerRequests as $prayerRequest)
            <article class="surface px-5 py-4">
                <h2 class="text-2xl">{{ $prayerRequest->title }}</h2>
                <p class="text-sm text-muted">{{ $prayerRequest->status->label() }} · {{ $prayerRequest->intention->label() }}</p>
                <div class="mt-3 flex gap-3 text-sm">
                    <a href="{{ route('admin.prayer-requests.edit', $prayerRequest) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.prayer-requests.approve', $prayerRequest) }}">@csrf<button>Approve</button></form>
                    <form method="POST" action="{{ route('admin.prayer-requests.reject', $prayerRequest) }}">@csrf<button>Reject</button></form>
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-6">{{ $prayerRequests->links() }}</div>
</x-admin-layout>

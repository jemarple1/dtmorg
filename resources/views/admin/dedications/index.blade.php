<x-admin-layout title="Dedications">
    <h1 class="text-4xl text-space">Dedications</h1>
    <p class="mt-3"><a href="{{ route('admin.accumulations.index') }}">Link unaffiliated mantra accumulations</a></p>
    <div class="mt-8 grid gap-4">
        @foreach ($dedications as $dedication)
            <article class="surface px-5 py-4">
                <p>{{ number_format($dedication->recitation_count) }} · {{ $dedication->mantra?->name }}</p>
                <p class="text-sm text-muted">{{ $dedication->prayerRequest?->title ?? 'All sentient beings' }} · {{ $dedication->attribution() }}</p>
            </article>
        @endforeach
    </div>
    <div class="mt-6">{{ $dedications->links() }}</div>
</x-admin-layout>

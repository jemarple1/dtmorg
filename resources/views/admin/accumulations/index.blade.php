<x-admin-layout title="Unaffiliated accumulations">
    <h1 class="text-4xl text-space">Unaffiliated mantra accumulations</h1>
    <p class="mt-3 max-w-3xl">These recitations are not yet connected to a prayer request. Linking them adds the count to that request, including the daily update sent to the person who asked for prayers.</p>
    @if ($errors->any())
        <div class="mt-4 border border-fire bg-white px-3 py-2 text-fire">
            <p>Please correct the following:</p>
            <ul class="plain-list mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2 class="mt-10 text-3xl text-space">Dedications without a prayer request</h2>
    <div class="mt-4 grid gap-4">
        @forelse ($dedications as $dedication)
            <article class="surface px-5 py-4">
                <p>{{ number_format($dedication->recitation_count) }} · {{ $dedication->mantra?->name ?? 'Mantra practice' }}</p>
                <p class="text-sm text-muted">{{ $dedication->attribution() }} · {{ $dedication->created_at?->format('F j, Y') }}</p>
                @if ($dedication->message)
                    <p class="mt-2">{{ $dedication->message }}</p>
                @endif
                @if ($prayerRequests->isEmpty())
                    <p class="mt-3 text-sm text-muted">Approve a prayer request before linking this dedication.</p>
                @else
                    <form method="POST" action="{{ route('admin.accumulations.dedications.link', $dedication) }}" class="mt-4 grid gap-3 md:grid-cols-[1fr_auto] md:items-end">
                        @csrf
                        <label class="label">Link to prayer request
                            <select class="field mt-1" name="prayer_request_id" required>
                                <option value="">Choose a prayer request</option>
                                @foreach ($prayerRequests as $prayerRequest)
                                    <option value="{{ $prayerRequest->id }}">{{ $prayerRequest->title }}</option>
                                @endforeach
                            </select>
                        </label>
                        <button class="btn-primary" type="submit">Link dedication</button>
                    </form>
                @endif
            </article>
        @empty
            <p>There are no unaffiliated dedications.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $dedications->links() }}</div>

    <h2 class="mt-10 text-3xl text-space">Commitment accumulations not yet dedicated</h2>
    <div class="mt-4 grid gap-4">
        @forelse ($commitments as $commitment)
            <article class="surface px-5 py-4">
                <p>{{ $commitment->mantraDisplayName() }}</p>
                <p class="text-sm text-muted">{{ number_format($commitment->unaffiliatedAccumulations()) }} of {{ number_format($commitment->accumulated_count) }} recitations are not yet dedicated toward a prayer request.</p>
                @if ($prayerRequests->isEmpty())
                    <p class="mt-3 text-sm text-muted">Approve a prayer request before linking these accumulations.</p>
                @else
                    <form method="POST" action="{{ route('admin.accumulations.commitments.link', $commitment) }}" class="mt-4 grid gap-3 md:grid-cols-[1fr_8rem_auto] md:items-end">
                        @csrf
                        <label class="label">Link to prayer request
                            <select class="field mt-1" name="prayer_request_id" required>
                                <option value="">Choose a prayer request</option>
                                @foreach ($prayerRequests as $prayerRequest)
                                    <option value="{{ $prayerRequest->id }}">{{ $prayerRequest->title }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="label">Amount
                            <input class="field mt-1" type="number" min="1" max="{{ $commitment->unaffiliatedAccumulations() }}" name="recitation_count" value="{{ $commitment->unaffiliatedAccumulations() }}" required>
                        </label>
                        <button class="btn-primary" type="submit">Link accumulations</button>
                    </form>
                @endif
            </article>
        @empty
            <p>There are no unaffiliated commitment accumulations.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $commitments->links() }}</div>
</x-admin-layout>

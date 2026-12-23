<x-layout title="Reminder preferences">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Reminder preferences</h1>
        <hr class="page-rule">
        @include('commitments.manage.partials.nav')

        <p class="mt-4">A daily email arrives until this commitment is over. It includes the mantra, your intention, and prayer requests for your practice. You can opt out at any time.</p>

        <form method="POST" action="{{ route('commitments.preferences.update', $token) }}" class="surface mt-6 grid gap-5 px-4 py-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="reminder_time" value="{{ old('reminder_time', substr((string) $commitment->reminder_time, 0, 5)) }}">
            <div>
                <label class="label" for="timezone">Timezone</label>
                <select class="field" id="timezone" name="timezone">
                    @foreach (timezone_identifiers_list() as $timezone)
                        <option value="{{ $timezone }}" @selected($commitment->timezone === $timezone)>{{ $timezone }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn-primary" type="submit">Save preferences</button>
        </form>

        <div class="mt-6 flex flex-wrap gap-3">
            <form method="POST" action="{{ route('commitments.cancel', $token) }}">@csrf<button class="btn-quiet">Cancel commitment</button></form>
            <a class="btn-quiet" href="{{ route('commitments.unsubscribe', $token) }}">Opt out of daily emails</a>
        </div>
    </div>
</x-layout>

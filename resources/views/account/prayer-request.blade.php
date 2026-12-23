<x-layout title="Manage prayer request">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <p><a href="{{ route('account') }}">Back to your account</a></p>
        <h1 class="mt-4 text-4xl text-space">{{ $prayerRequest->title }}</h1>
        <hr class="page-rule">
        <p>Status: {{ $prayerRequest->status->label() }}</p>
        @if ($prayerRequest->isPubliclyVisible())
            <p class="mt-2"><a href="{{ route('prayer-requests.show', $prayerRequest) }}">View the public page</a></p>
        @endif

        @if ($canEdit)
            <form method="POST" action="{{ route('account.prayer-requests.update', $prayerRequest) }}" class="surface mt-6 grid gap-5 px-4 py-5">
                @csrf
                @method('PUT')
                <div>
                    <label class="label" for="title">Title</label>
                    <input class="field" id="title" name="title" value="{{ old('title', $prayerRequest->title) }}" required>
                    @error('title') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="description">Description</label>
                    <textarea class="field" id="description" name="description" rows="5" required>{{ old('description', $prayerRequest->description) }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="intention">Intention</label>
                    <select class="field" id="intention" name="intention">
                        @foreach ($intentions as $intention)
                            <option value="{{ $intention->value }}" @selected(old('intention', $prayerRequest->intention->value) === $intention->value)>{{ $intention->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="person_name">Name of the person</label>
                    <input class="field" id="person_name" name="person_name" value="{{ old('person_name', $prayerRequest->person_name) }}">
                </div>
                <div>
                    <label class="label" for="passed_on">Date they passed away</label>
                    <input class="field" id="passed_on" type="date" name="passed_on" value="{{ old('passed_on', $prayerRequest->passed_on?->toDateString()) }}">
                </div>
                <div>
                    <label class="label" for="location">Location</label>
                    <input class="field" id="location" name="location" value="{{ old('location', $prayerRequest->location) }}">
                </div>
                <div>
                    <label class="label" for="recitation_goal">Recitation goal</label>
                    <input class="field" id="recitation_goal" type="number" min="1" name="recitation_goal" value="{{ old('recitation_goal', $prayerRequest->recitation_goal) }}">
                </div>
                <button class="btn-primary" type="submit">Save changes</button>
            </form>
        @else
            <p class="mt-4">{{ $prayerRequest->description }}</p>
            <p class="mt-3 text-sm text-muted">{{ $prayerRequest->intention->label() }}</p>
            <p class="mt-4">This request can no longer be edited here because it has already been reviewed.</p>
        @endif
    </div>
</x-layout>

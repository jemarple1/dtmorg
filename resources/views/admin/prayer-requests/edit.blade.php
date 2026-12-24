<x-admin-layout title="Edit prayer request">
    <h1 class="text-4xl text-space">Edit prayer request</h1>
    <form method="POST" action="{{ route('admin.prayer-requests.update', $prayerRequest) }}" enctype="multipart/form-data" class="surface mt-8 grid max-w-2xl gap-4 px-5 py-6">
        @csrf
        @method('PUT')
        <label class="label">Who or what this is for<input class="field mt-1" name="title" value="{{ old('title', $prayerRequest->title) }}"></label>
        <label class="label">Why prayers are needed<input class="field mt-1" name="need" maxlength="40" value="{{ old('need', $prayerRequest->need) }}"></label>
        <label class="label">What they are praying for<input class="field mt-1" name="intention_phrase" maxlength="48" value="{{ old('intention_phrase', $prayerRequest->intention_phrase) }}"></label>
        <label class="label">Name of the person<input class="field mt-1" name="person_name" value="{{ old('person_name', $prayerRequest->person_name) }}"></label>
        <label class="label">Date they passed away<input class="field mt-1" type="date" name="passed_on" value="{{ old('passed_on', $prayerRequest->passed_on?->format('Y-m-d')) }}"></label>
        <label class="label">Location<input class="field mt-1" name="location" value="{{ old('location', $prayerRequest->location) }}"></label>
        <label class="label">Recitation goal<input class="field mt-1" type="number" min="1" name="recitation_goal" value="{{ old('recitation_goal', $prayerRequest->recitation_goal) }}"></label>
        <label class="label">Photo<input class="field mt-1" type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
        @if ($prayerRequest->photoUrl())
            <img src="{{ $prayerRequest->photoUrl() }}" alt="" class="max-h-48 w-full object-cover">
        @endif
        <label class="label">Description<textarea class="field mt-1" name="description" rows="5">{{ old('description', $prayerRequest->description) }}</textarea></label>
        <label class="label">Intention
            <select class="field mt-1" name="intention">
                @foreach (\App\PrayerIntention::cases() as $intention)
                    <option value="{{ $intention->value }}" @selected($prayerRequest->intention === $intention)>{{ $intention->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="label">Mantra
            <select class="field mt-1" name="mantra_id">
                @foreach ($mantras as $mantra)
                    <option value="{{ $mantra->id }}" @selected($prayerRequest->mantra_id === $mantra->id)>{{ $mantra->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="label">Custom mantra<input class="field mt-1" name="custom_mantra_name" value="{{ old('custom_mantra_name', $prayerRequest->custom_mantra_name) }}"></label>
        <label class="label">Dedication instructions<textarea class="field mt-1" name="dedication_instructions">{{ old('dedication_instructions', $prayerRequest->dedication_instructions) }}</textarea></label>
        <label class="label">Display
            <select class="field mt-1" name="display_preference">
                <option value="anonymous" @selected($prayerRequest->display_preference === 'anonymous')>Anonymous</option>
                <option value="public" @selected($prayerRequest->display_preference === 'public')>Public first name</option>
            </select>
        </label>
        <label class="label">Status
            <select class="field mt-1" name="status">
                @foreach (\App\PrayerRequestStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected($prayerRequest->status === $status)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked($prayerRequest->is_featured)> Feature</label>
        <button class="btn-primary">Save</button>
    </form>
</x-admin-layout>

<x-layout title="Submit a Prayer Request">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Submit a Prayer Request</h1>
        <hr class="page-rule">
        <p>A prayer request can be many things: a loved one who is sick or dying, one’s own development, a project, or another sincere intention. Requests are reviewed before they appear publicly. Please share only what you are comfortable having published.</p>
        <form method="POST" action="{{ route('prayer-requests.store') }}" enctype="multipart/form-data" class="surface mt-6 grid gap-5 px-4 py-5" x-data="{ mantraId: '{{ old('mantra_id') }}', customIds: {{ $mantras->where('is_custom_option', true)->pluck('id')->values() }} }">
            @csrf
            <x-honeypot />
            <div>
                <label class="label" for="name">Name <span class="text-muted">(optional)</span></label>
                <input class="field" id="name" name="name" value="{{ old('name', auth()->user()?->name) }}">
            </div>
            <div>
                <label class="label" for="email">Email <span class="text-muted">(optional and private)</span></label>
                <input class="field" id="email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}">
                <p class="mt-1 text-sm text-muted">If you share an email, we will send a daily private note with how many mantras were dedicated toward your request. Your email is never shown publicly.</p>
            </div>
            <div>
                <label class="label" for="title">Title</label>
                <input class="field" id="title" name="title" value="{{ old('title') }}" required>
                @error('title') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="person_name">Name of the person <span class="text-muted">(optional)</span></label>
                <input class="field" id="person_name" name="person_name" value="{{ old('person_name') }}">
                @error('person_name') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="passed_on">Date they passed away <span class="text-muted">(optional)</span></label>
                <input class="field" id="passed_on" type="date" name="passed_on" value="{{ old('passed_on') }}">
                @error('passed_on') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="location">Location <span class="text-muted">(optional)</span></label>
                <input class="field" id="location" name="location" value="{{ old('location') }}">
                @error('location') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="photo">Photo <span class="text-muted">(optional)</span></label>
                <input class="field" id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                <p class="mt-1 text-sm text-muted">A photo may appear on the public page and when the request is shared.</p>
                @error('photo') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="recitation_goal">Requested recitation or offering count <span class="text-muted">(optional)</span></label>
                <input class="field" id="recitation_goal" type="number" min="1" name="recitation_goal" value="{{ old('recitation_goal') }}">
                <p class="mt-1 text-sm text-muted">You may ask the community to complete a certain recitation or offering. If you set a count, the public page will show progress toward that number.</p>
                @error('recitation_goal') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="description">Description</label>
                <textarea class="field" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="intention">Intention</label>
                <select class="field" id="intention" name="intention">
                    @foreach ($intentions as $intention)
                        <option value="{{ $intention->value }}" @selected(old('intention') === $intention->value)>{{ $intention->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label" for="mantra_id">Requested practice or recitation</label>
                <select class="field" id="mantra_id" name="mantra_id" x-model="mantraId">
                    @foreach ($mantras as $mantra)
                        <option value="{{ $mantra->id }}">{{ $mantra->name }}</option>
                    @endforeach
                </select>
            </div>
            <div x-show="customIds.includes(Number(mantraId))" x-cloak>
                <label class="label" for="custom_mantra_name">Custom mantra name</label>
                <input class="field" id="custom_mantra_name" name="custom_mantra_name" value="{{ old('custom_mantra_name') }}">
            </div>
            <div>
                <label class="label" for="dedication_instructions">Dedication instructions <span class="text-muted">(optional)</span></label>
                <textarea class="field" id="dedication_instructions" name="dedication_instructions" rows="3">{{ old('dedication_instructions') }}</textarea>
            </div>
            <div>
                <label class="label" for="display_preference">Display preference</label>
                <select class="field" id="display_preference" name="display_preference">
                    <option value="anonymous">Show anonymously</option>
                    <option value="public">Show my first name</option>
                </select>
            </div>
            <label class="flex items-start gap-3">
                <input type="checkbox" name="consent_to_publish" value="1" class="mt-1" required>
                <span>I consent to this request being published if it is approved.</span>
            </label>
            @error('consent_to_publish') <p class="text-sm text-fire">{{ $message }}</p> @enderror
            <button class="btn-primary" type="submit">Submit for review</button>
        </form>
    </div>
</x-layout>

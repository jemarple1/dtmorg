<x-layout title="Submit a Prayer Request">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Submit a Prayer Request</h1>
        <hr class="page-rule">
        <p>Keep it short. Name who or what the prayers are for, why they are needed, and what you are praying for. Requests are reviewed before they appear publicly.</p>
        <form
            method="POST"
            action="{{ route('prayer-requests.store') }}"
            enctype="multipart/form-data"
            class="surface mt-6 grid gap-5 px-4 py-5"
            x-data="prayerRequestForm({
                subjectType: @js(old('subject_type', '')),
                subjectName: @js(old('subject_name', '')),
                need: @js(old('need', '')),
                intentionPhrase: @js(old('intention_phrase', '')),
                hasDied: @js((bool) old('has_died')),
                passedOn: @js(old('passed_on', '')),
                anonymous: @js((bool) old('anonymous')),
                mantraId: @js(old('mantra_id', '')),
                customIds: @js($mantras->where('is_custom_option', true)->pluck('id')->values()),
            })"
        >
            @csrf
            <x-honeypot />

            <fieldset>
                <legend class="label">Who or what is this for?</legend>
                <div class="mt-2 grid gap-2">
                    @foreach ($subjects as $subject)
                        <label class="flex items-center gap-3">
                            <input type="radio" name="subject_type" value="{{ $subject->value }}" x-model="subjectType" @checked(old('subject_type') === $subject->value) required>
                            <span>{{ $subject->label() }}</span>
                        </label>
                    @endforeach
                </div>
                @error('subject_type') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </fieldset>

            <div x-show="subjectType" x-cloak>
                <label class="label" for="subject_name" x-text="namePrompt">Who or what is this for</label>
                <input class="field" id="subject_name" name="subject_name" maxlength="80" x-model="subjectName" value="{{ old('subject_name') }}">
                @error('subject_name') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>

            <div x-show="subjectType" x-cloak>
                <label class="label" for="need">Why prayers are needed</label>
                <input class="field" id="need" name="need" maxlength="40" x-model="need" value="{{ old('need') }}" placeholder="cancer, job loss, died, war">
                <p class="mt-1 text-sm text-muted">A few words only.</p>
                @error('need') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>

            <div x-show="subjectType" x-cloak>
                <label class="label" for="intention_phrase">What are you praying for?</label>
                <input class="field" id="intention_phrase" name="intention_phrase" maxlength="48" x-model="intentionPhrase" value="{{ old('intention_phrase') }}" placeholder="Rebirth in Sukhavati, Peace, Healing">
                @error('intention_phrase') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>

            <div x-show="subjectType === 'person'" x-cloak>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="has_died" value="1" x-model="hasDied" @checked(old('has_died'))>
                    <span>They have died</span>
                </label>
            </div>

            <div x-show="subjectType === 'person' && hasDied" x-cloak>
                <label class="label" for="passed_on">Date they passed away</label>
                <input class="field" id="passed_on" type="date" name="passed_on" x-model="passedOn" value="{{ old('passed_on') }}">
                @error('passed_on') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>

            <div x-show="showsLocation" x-cloak>
                <label class="label" for="location">Location <span class="text-muted">(optional)</span></label>
                <input class="field" id="location" name="location" value="{{ old('location') }}">
                @error('location') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>

            <div x-show="subjectType === 'person'" x-cloak>
                <label class="label" for="photo">Photo <span class="text-muted">(optional)</span></label>
                <input class="field" id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                <p class="mt-1 text-sm text-muted">A photo may appear on the public page and when the request is shared.</p>
                @error('photo') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>

            <div x-show="subjectType" x-cloak>
                <label class="label" for="description">Longer description <span class="text-muted">(optional)</span></label>
                <textarea class="field" id="description" name="description" rows="5">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>

            <div x-show="subjectType" x-cloak>
                <label class="label" for="mantra_id">Requested practice or recitation <span class="text-muted">(optional)</span></label>
                <select class="field" id="mantra_id" name="mantra_id" x-model="mantraId">
                    <option value="">Any sincere practice</option>
                    @foreach ($mantras as $mantra)
                        <option value="{{ $mantra->id }}">{{ $mantra->name }}</option>
                    @endforeach
                </select>
            </div>
            <div x-show="customIds.includes(Number(mantraId))" x-cloak>
                <label class="label" for="custom_mantra_name">Custom mantra name</label>
                <input class="field" id="custom_mantra_name" name="custom_mantra_name" value="{{ old('custom_mantra_name') }}">
                @error('custom_mantra_name') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div x-show="subjectType" x-cloak>
                <label class="label" for="recitation_goal">Requested recitation or offering count <span class="text-muted">(optional)</span></label>
                <input class="field" id="recitation_goal" type="number" min="1" name="recitation_goal" value="{{ old('recitation_goal') }}">
                @error('recitation_goal') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div x-show="subjectType" x-cloak>
                <label class="label" for="dedication_instructions">Dedication instructions <span class="text-muted">(optional)</span></label>
                <textarea class="field" id="dedication_instructions" name="dedication_instructions" rows="3">{{ old('dedication_instructions') }}</textarea>
            </div>

            <label class="flex items-start gap-3">
                <input type="checkbox" name="anonymous" value="1" class="mt-1" x-model="anonymous" @checked(old('anonymous'))>
                <span>Submit anonymously</span>
            </label>

            <div x-show="!anonymous" x-cloak>
                <label class="label" for="name">Your name <span class="text-muted">(optional)</span></label>
                <input class="field" id="name" name="name" value="{{ old('name', auth()->user()?->name) }}">
            </div>
            <div x-show="!anonymous" x-cloak>
                <label class="label" for="email">Your email <span class="text-muted">(optional and private)</span></label>
                <input class="field" id="email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}">
                <p class="mt-1 text-sm text-muted">If you share an email, we will send a daily private note with how many mantras were dedicated toward your request. Your email is never shown publicly.</p>
            </div>

            <label class="flex items-start gap-3">
                <input type="checkbox" name="consent_to_publish" value="1" class="mt-1" required>
                <span>I consent to this request being published if it is approved.</span>
            </label>
            @error('consent_to_publish') <p class="text-sm text-fire">{{ $message }}</p> @enderror

            <div class="notice-prayers" x-show="subjectType" x-cloak>
                <p class="font-display text-xl text-space">Preview</p>
                <p class="mt-2">This is how the request will appear in emails and on the homepage:</p>
                <p class="mt-2 font-display text-2xl" x-text="preview"></p>
            </div>

            <button class="btn-primary" type="submit">Submit for review</button>
        </form>
    </div>
</x-layout>

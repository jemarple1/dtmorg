<x-layout :title="'Dedicate '.$practice->name" :description="$practice->description">
    <article class="mx-auto max-w-4xl px-4 py-8">
        <p><a href="{{ route('dedicate.index') }}">Dedicate Your Practice</a></p>
        <h1 class="mt-4 text-4xl text-space">{{ $practice->name }}</h1>
        <hr class="page-rule">
        @if ($practice->transliteration)
            <p class="mantra-transliteration">{{ $practice->transliteration }}</p>
        @endif
        <p class="mt-4">{{ $practice->description }}</p>
        @if ($practice->requiresTransmissionNote())
            <p class="notice-transmission mt-4">This practice may require empowerment, reading transmission, or instruction from a qualified teacher. Please follow the guidance of your lineage.</p>
        @endif

        <h2 class="mt-10 text-3xl text-space">Prayer requests for dedication today</h2>
        <hr class="page-rule">
        <p>Read these requests, complete the practice, then confirm below. The text is written so it is easy to dedicate.</p>
        <label class="label mt-4" for="dedication_text">Dedication text</label>
        <textarea class="field dedication-text" id="dedication_text" rows="16" readonly>{{ $dedicationText }}</textarea>

        <form method="POST" action="{{ route('dedicate.store', $practice) }}" class="surface mt-8 grid gap-4 px-4 py-5" x-data="{ visibility: '{{ old('visibility', 'anonymous') }}' }">
            @csrf
            <x-honeypot />
            <h2 class="text-2xl text-space">Confirm this offering</h2>
            <p>When you confirm, this practice will be recorded under each prayer request for today.</p>

            @if ($practice->is_custom_option)
                <div>
                    <label class="label" for="custom_mantra_name">Name of your mantra</label>
                    <input class="field" id="custom_mantra_name" name="custom_mantra_name" value="{{ old('custom_mantra_name') }}" required>
                    @error('custom_mantra_name') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
                </div>
            @endif

            @if ($practice->usesRecitationCount())
                <div>
                    <label class="label" for="recitation_count">Number of recitations <span class="text-muted">(optional)</span></label>
                    <input class="field" id="recitation_count" type="number" min="1" name="recitation_count" value="{{ old('recitation_count', 1) }}">
                    @error('recitation_count') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
                </div>
            @endif

            <div>
                <label class="label" for="visibility">Display</label>
                <select class="field" id="visibility" name="visibility" x-model="visibility">
                    <option value="anonymous">Dedicate anonymously</option>
                    <option value="named">Share my name</option>
                </select>
            </div>
            <div x-show="visibility === 'named'" x-cloak>
                <label class="label" for="name">Name</label>
                <input class="field" id="name" name="name" value="{{ old('name') }}">
                @error('name') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <button class="btn-primary" type="submit">Confirm dedication</button>
        </form>
    </article>
</x-layout>

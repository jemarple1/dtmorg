@php($mantra = $mantra ?? null)
<label class="label">Name<input class="field mt-1" name="name" value="{{ old('name', $mantra?->name) }}" required></label>
<label class="label">Slug<input class="field mt-1" name="slug" value="{{ old('slug', $mantra?->slug) }}"></label>
<label class="label">Transliteration<input class="field mt-1" name="transliteration" value="{{ old('transliteration', $mantra?->transliteration) }}"></label>
<label class="label">Description<textarea class="field mt-1" name="description" rows="4">{{ old('description', $mantra?->description) }}</textarea></label>
<label class="label">Tradition notes<textarea class="field mt-1" name="tradition_notes" rows="4">{{ old('tradition_notes', $mantra?->tradition_notes) }}</textarea></label>
<label class="label">Source sutra<input class="field mt-1" name="source_sutra" value="{{ old('source_sutra', $mantra?->source_sutra) }}"></label>
<label class="label">Reference URL<input class="field mt-1" type="url" name="reference_url" value="{{ old('reference_url', $mantra?->reference_url) }}"></label>
<label class="label">YouTube URL<input class="field mt-1" type="url" name="youtube_url" value="{{ old('youtube_url', $mantra?->youtube_url) }}"></label>
<label class="label">Section
    <select class="field mt-1" name="section">
        @foreach (\App\MantraSection::cases() as $section)
            <option value="{{ $section->value }}" @selected(old('section', $mantra?->section?->value ?? 'open') === $section->value)>{{ $section->label() }}</option>
        @endforeach
    </select>
</label>
<label class="label">Category
    <select class="field mt-1" name="category">
        @foreach (\App\PracticeCategory::cases() as $category)
            <option value="{{ $category->value }}" @selected(old('category', $mantra?->category?->value ?? 'mantra') === $category->value)>{{ $category->label() }}</option>
        @endforeach
    </select>
</label>
<label class="label">Display order<input class="field mt-1" type="number" name="sort_order" value="{{ old('sort_order', $mantra?->sort_order ?? 0) }}"></label>
<label class="label">Image<input class="field mt-1" type="file" name="image" accept="image/*"></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $mantra?->is_active ?? true))> Active</label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_custom_option" value="1" @checked(old('is_custom_option', $mantra?->is_custom_option))> Custom mantra option</label>

@php($post = $post ?? null)
<label class="label">Title<input class="field mt-1" name="title" value="{{ old('title', $post?->title) }}" required></label>
<label class="label">Content<textarea class="field mt-1" name="content" rows="8" required>{{ old('content', $post?->content) }}</textarea></label>
<label class="label">Image<input class="field mt-1" type="file" name="image" accept="image/*"></label>
<label class="label">External URL<input class="field mt-1" name="external_url" value="{{ old('external_url', $post?->external_url) }}"></label>
<label class="label">Status
    <select class="field mt-1" name="status">
        @foreach (\App\SocialPostStatus::cases() as $status)
            <option value="{{ $status->value }}" @selected(old('status', $post?->status?->value) === $status->value)>{{ $status->label() }}</option>
        @endforeach
    </select>
</label>
<label class="label">Publication date<input class="field mt-1" type="date" name="scheduled_date" value="{{ old('scheduled_date', $post?->scheduled_for?->toDateString()) }}"></label>
<label class="label">Publication time<input class="field mt-1" type="time" name="scheduled_time" value="{{ old('scheduled_time', $post?->scheduled_for?->format('H:i')) }}"></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post?->is_featured))> Feature on homepage</label>

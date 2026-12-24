<x-layout title="Add a custom practice">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Add a custom practice</h1>
        <hr class="page-rule">
        <p>Share a practice that others may heart. If the practice requires transmission, please follow the guidance of your teacher.</p>
        <form method="POST" action="{{ route('custom-practices.store') }}" class="surface mt-6 grid gap-5 px-4 py-5">
            @csrf
            <div>
                <label class="label" for="title">Title</label>
                <input class="field" id="title" name="title" value="{{ old('title') }}" required>
                @error('title') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="description">Description</label>
                <textarea class="field" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="practice_text">Practice text <span class="text-muted">(optional)</span></label>
                <textarea class="field" id="practice_text" name="practice_text" rows="4">{{ old('practice_text') }}</textarea>
                @error('practice_text') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="requires_transmission" value="1" @checked(old('requires_transmission'))>
                This practice may require transmission
            </label>
            <button class="btn-primary" type="submit">Share this practice</button>
        </form>
    </div>
</x-layout>

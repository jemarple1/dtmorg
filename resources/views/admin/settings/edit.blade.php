<x-admin-layout title="Settings">
    <h1 class="text-4xl text-space">Website settings</h1>
    <form method="POST" action="{{ route('admin.settings.update') }}" class="surface mt-8 grid max-w-2xl gap-4 px-5 py-6">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <div class="border border-fire bg-white px-3 py-2 text-fire">
                <ul class="plain-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <label class="label">Site name<input class="field mt-1" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Dedicate the Merit') }}"></label>
        <label class="label">Contact email<input class="field mt-1" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"></label>
        <label class="label">Yearly goal for each mantra<input class="field mt-1" type="number" min="1" name="yearly_mantra_goal" value="{{ old('yearly_mantra_goal', $settings['yearly_mantra_goal'] ?? 1080000) }}"></label>
        <p class="text-sm text-muted">This shared goal applies to every mantra for the current year. The default is 1,080,000 recitations.</p>
        <label class="label">Prayer email interval hours<input class="field mt-1" type="number" name="prayer_email_interval_hours" value="{{ old('prayer_email_interval_hours', $settings['prayer_email_interval_hours'] ?? 48) }}"></label>
        <label class="label">Reminder introduction<textarea class="field mt-1" name="reminder_intro">{{ old('reminder_intro', $settings['reminder_intro'] ?? '') }}</textarea></label>
        <label class="label">Dedication statement<textarea class="field mt-1" name="dedication_statement" rows="4">{{ old('dedication_statement', $settings['dedication_statement'] ?? '') }}</textarea></label>
        <button class="btn-primary">Save settings</button>
    </form>
</x-admin-layout>

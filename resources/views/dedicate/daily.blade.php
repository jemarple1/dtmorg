<x-layout :title="$practice->name" :description="$practice->description">
    <article class="mx-auto max-w-4xl px-4 py-8">
        <p><a href="{{ route('dedicate.index') }}">Dedicate Your Practice</a></p>
        <h1 class="mt-4 text-4xl text-space">{{ $practice->name }}</h1>
        <hr class="page-rule">
        <p>{{ $practice->description }}</p>
        <p class="mt-3">Add your name and email. Each day we will send the entire prayer list so you can dedicate the practice you already do.</p>

        <form method="POST" action="{{ route('dedicate.daily.store') }}" class="surface mt-6 grid gap-5 px-4 py-5" x-data="{ timezone: '{{ old('timezone', 'America/New_York') }}' }" x-init="timezone = Intl.DateTimeFormat().resolvedOptions().timeZone || timezone">
            @csrf
            <x-honeypot />
            <input type="hidden" name="timezone" :value="timezone">

            @if ($errors->any())
                <div class="border border-fire bg-white px-3 py-2 text-fire">
                    <p>Please correct the following:</p>
                    <ul class="plain-list mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label class="label" for="name">Name</label>
                <input class="field" id="name" name="name" value="{{ old('name', auth()->user()?->name) }}" required>
                @error('name') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="email">Email</label>
                <input class="field" id="email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required>
                @error('email') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <p class="text-sm text-muted">No account is required. We will email the full prayer list each day. You may unsubscribe from those emails at any time.</p>
            <p>
                <button class="btn-primary" type="submit">Receive the prayer list daily</button>
            </p>
        </form>
    </article>
</x-layout>

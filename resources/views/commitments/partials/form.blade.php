@php
    $amountPresets = [100, 1000, 10000, 100000, 1000000];
    $timeframePresets = [7, 14, 21, 30, 49, 90, 180, 365];
    $oldAmount = old('amount_preset', '10000');
    $oldTimeframe = old('timeframe', '30');
    $amountIndex = array_search((int) $oldAmount, $amountPresets, true);
    $timeframeIndex = array_search((int) $oldTimeframe, $timeframePresets, true);
@endphp

<form method="POST" action="{{ route('commitments.store') }}" class="surface mt-6 grid gap-5 px-4 py-5"
      x-data="commitmentForm({
          amountIndex: {{ $amountIndex === false ? 2 : $amountIndex }},
          timeframeIndex: {{ $timeframeIndex === false ? 3 : $timeframeIndex }},
          startsOn: '{{ old('starts_on', now()->toDateString()) }}',
          timezone: '{{ old('timezone', 'America/New_York') }}'
      })">
    @csrf
    <x-honeypot />
    <input type="hidden" name="mantra_id" value="{{ $mantra->id }}">
    <input type="hidden" name="amount_preset" value="{{ old('amount_preset', '10000') }}" :value="amountPreset">
    <input type="hidden" name="timeframe" value="{{ old('timeframe', '30') }}" :value="timeframe">
    <input type="hidden" name="starts_on" value="{{ old('starts_on', now()->toDateString()) }}">
    <input type="hidden" name="timezone" value="{{ old('timezone', 'America/New_York') }}" :value="timezone">
    <input type="hidden" name="reminder_time" value="08:00">
    @if ($prayerRequest)
        <input type="hidden" name="prayer_request_id" value="{{ $prayerRequest->id }}">
    @endif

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

    @if ($mantra->is_custom_option)
        <div>
            <label class="label" for="custom_mantra_name">Name of your mantra</label>
            <input class="field" id="custom_mantra_name" name="custom_mantra_name" value="{{ old('custom_mantra_name') }}" required>
        </div>
    @endif

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="label" for="name">Name <span class="text-muted">(optional)</span></label>
            <input class="field" id="name" name="name" value="{{ old('name', auth()->user()?->name) }}">
        </div>
        <div>
            <label class="label" for="email">Email address</label>
            <input class="field" id="email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required>
        </div>
    </div>
    <p class="text-sm text-muted">We will send your private practice link and daily reminders to this address. No account is required. If you are signed in, this commitment is also saved to your account.</p>

    <div>
        <label class="label" for="amount_slider">How many recitations will you accumulate?</label>
        <p class="mb-2 text-center font-display text-2xl font-bold text-space" x-text="formatAmount(target)"></p>
        <input class="slider" id="amount_slider" type="range" min="0" max="4" step="1" x-model.number="amountIndex">
        <p class="mt-1 text-sm text-muted">100 · 1,000 · 10,000 · 100,000 · 1,000,000</p>
    </div>

    <div>
        <label class="label" for="timeframe_slider">Over what period?</label>
        <p class="mb-2 text-center font-display text-2xl font-bold text-earth" x-text="timeframeLabel()"></p>
        <input class="slider" id="timeframe_slider" type="range" min="0" max="7" step="1" x-model.number="timeframeIndex">
        <p class="mt-1 text-sm text-muted">7 days · 14 · 21 · 30 · 49 · 3 months · 6 months · 1 year</p>
    </div>

    <div class="daily-estimate">
        <p>Estimated daily practice</p>
        <p class="font-display text-2xl font-bold text-air" x-text="dailyTarget ? formatAmount(dailyTarget) + ' recitations per day' : ''"></p>
        <p class="text-sm" x-text="formatAmount(target) + ' recitations over ' + timeframeLabel() + ', beginning today.'"></p>
    </div>

    <div>
        <label class="label" for="dedication_intention">Your intention</label>
        <textarea class="field" id="dedication_intention" name="dedication_intention" rows="3" placeholder="For the benefit of all beings">{{ old('dedication_intention', $prayerRequest?->title) }}</textarea>
        <p class="mt-1 text-sm text-muted">This intention will appear in your daily practice email.</p>
    </div>

    <div class="notice-prayers">
        <p class="font-display text-xl font-bold text-space">Your daily practice email</p>
        <ol class="practice-email-points mt-3">
            <li>The mantra and your intention</li>
            <li>Prayer requests for {{ $mantra->name }} during this commitment</li>
            <li>Every prayer request submitted that day</li>
            <li>A Dedicate button that confirms today’s mantras</li>
        </ol>
        <p class="mt-3 text-sm">This commitment is offered toward all prayer requests. You may opt out from the email at any time.</p>
        <input type="hidden" name="receive_prayer_requests" value="1">
    </div>

    <p>
        <button class="btn-primary" type="submit">Submit this commitment</button>
    </p>
</form>

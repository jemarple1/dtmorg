<x-mail::message>
<div style="text-align: center;">
<p style="font-size: 28px; font-weight: 700; line-height: 1.3; margin-bottom: 8px;">{{ $commitment->mantraDisplayName() }}</p>
@if ($commitment->mantra?->transliteration)
<p style="font-size: 24px; font-weight: 700; line-height: 1.35;">{{ $commitment->mantra->transliteration }}</p>
@endif
</div>

@if (filled($commitment->dedication_intention))
**Your intention**

{{ $commitment->dedication_intention }}
@else
**Your intention**

May this practice benefit all beings.
@endif

This commitment is offered toward all prayer requests.

@if ($mantraPeriodPrayerRequests->isNotEmpty())
## Prayer requests for this mantra
@foreach ($mantraPeriodPrayerRequests as $prayerRequest)
**[{{ $prayerRequest->title }}]({{ route('prayer-requests.show', $prayerRequest) }})**

{{ $prayerRequest->mantraDisplayName() }}

{{ $prayerRequest->description }}

@endforeach
@endif

@if ($todaysPrayerRequests->isNotEmpty())
## Prayer requests submitted today
@foreach ($todaysPrayerRequests as $prayerRequest)
**[{{ $prayerRequest->title }}]({{ route('prayer-requests.show', $prayerRequest) }})**

{{ $prayerRequest->mantraDisplayName() }}

{{ \Illuminate\Support\Str::limit($prayerRequest->description, 220) }}

@endforeach
@endif

You may dedicate some or all of today's recitations toward these requests.

@if ($suggestedAmount > 0)
Please confirm how many mantras you recited. The suggested amount is **{{ number_format($suggestedAmount) }}**. You may confirm that number or enter a different amount.

<x-mail::button :url="$confirmUrl">
Confirm today's amount
</x-mail::button>
@endif

[Open your practice page]({{ $manageUrl }})

Daily reminders continue until this commitment is over.

[Opt out of these emails]({{ $unsubscribeUrl }})

{{ config('app.name') }}
</x-mail::message>

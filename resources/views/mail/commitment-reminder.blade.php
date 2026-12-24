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

Read the prayer requests. Recite. Then click **Dedicate** to confirm today’s mantras.

@if ($mantraPeriodPrayerRequests->isNotEmpty())
## Prayer requests for this practice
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

@if ($suggestedAmount > 0)
Click Dedicate to confirm **{{ number_format($suggestedAmount) }}** recitations for today.

<x-mail::button :url="$confirmUrl">
Dedicate
</x-mail::button>
@endif

[Open your practice page]({{ $manageUrl }})

This email continues each day until the commitment ends.

[Opt out of these emails]({{ $unsubscribeUrl }})

{{ config('app.name') }}
</x-mail::message>

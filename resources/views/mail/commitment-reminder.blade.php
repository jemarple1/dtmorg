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

Read the prayer requests. Then click **Dedicate** to confirm today’s practice.

@if ($mantraPeriodPrayerRequests->isNotEmpty())
## Prayer requests for this practice
@foreach ($mantraPeriodPrayerRequests as $prayerRequest)
[{{ $prayerRequest->dedicationLine() }}]({{ route('prayer-requests.show', $prayerRequest) }})

@endforeach
@endif

@if ($todaysPrayerRequests->isNotEmpty())
## Prayer requests submitted today
@foreach ($todaysPrayerRequests as $prayerRequest)
[{{ $prayerRequest->dedicationLine() }}]({{ route('prayer-requests.show', $prayerRequest) }})

@endforeach
@endif

@if ($tracksRecitations && $suggestedAmount > 0)
Click Dedicate to confirm **{{ number_format($suggestedAmount) }}** recitations for today.
@else
Click Dedicate to confirm today’s practice.
@endif

<x-mail::button :url="$confirmUrl">
Dedicate
</x-mail::button>

[Open your practice page]({{ $manageUrl }})

This email continues each day until the commitment ends.

[Opt out of these emails]({{ $unsubscribeUrl }})

{{ config('app.name') }}
</x-mail::message>

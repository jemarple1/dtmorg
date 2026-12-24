<x-mail::message>
# Mantras dedicated toward your prayer request

**{{ $prayerRequest->dedicationLine() }}**

On {{ $reportDate->format('F j, Y') }}, **{{ number_format($dailyCount) }}** mantra recitations were dedicated toward this request.

The running total dedicated toward this request is **{{ number_format($totalCount) }}**.

These counts are user-reported. May the merit of this practice bring benefit.

@if ($prayerRequest->isPubliclyVisible())
<x-mail::button :url="route('prayer-requests.show', $prayerRequest)">
View prayer request
</x-mail::button>
@endif

[Opt out of these daily updates]({{ $unsubscribeUrl }})

{{ config('app.name') }}
</x-mail::message>

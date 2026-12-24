<x-mail::message>
# A prayer request for your practice

{{ $prayerRequest->dedicationLine() }}

You can use this request as part of your practice. If you wish, dedicate some or all of your mantra recitations toward this aspiration.

<x-mail::button :url="$prayerUrl">
View prayer request
</x-mail::button>

[Unsubscribe from prayer request emails]({{ $unsubscribeUrl }})

{{ config('app.name') }}
</x-mail::message>

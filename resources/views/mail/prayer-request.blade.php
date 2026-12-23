<x-mail::message>
# A prayer request for your practice

A prayer request has been shared with the community. The requested practice is **{{ $prayerRequest->mantraDisplayName() }}**.

**{{ $prayerRequest->title }}**

{{ \Illuminate\Support\Str::limit($prayerRequest->description, 280) }}

You can use this request as part of your practice. If you wish, dedicate some or all of your mantra recitations toward this aspiration.

<x-mail::button :url="$prayerUrl">
View prayer request
</x-mail::button>

[Unsubscribe from prayer request emails]({{ $unsubscribeUrl }})

{{ config('app.name') }}
</x-mail::message>

<x-mail::message>
# Your commitment has been received

May your practice bring benefit to all beings.

You made a commitment to accumulate **{{ number_format($commitment->target_count) }}** recitations of **{{ $commitment->mantraDisplayName() }}**.

**Start:** {{ $commitment->starts_on->format('F j, Y') }}  
**Completion:** {{ $commitment->ends_on->format('F j, Y') }}  
**Daily target:** approximately {{ number_format($commitment->dailyTarget()) }} recitations

Each day until this commitment is over, we will email you the mantra, your intention, and prayer requests you can use as part of your practice. Every reminder includes a link to opt out.

Please use the private link below to confirm this email and record your practice.

<x-mail::button :url="$manageUrl">
Open your practice page
</x-mail::button>

This link is private. Please do not share it.

With care,<br>
{{ config('app.name') }}
</x-mail::message>

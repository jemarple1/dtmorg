<x-mail::message>
# {{ $commitment->isDailyPractice() ? 'Your daily practice list is ready' : 'Your commitment has been received' }}

May your practice bring benefit to all beings.

@if ($commitment->isDailyPractice())
Each day we will email the entire prayer list. Dedicate the practice you already do. There is no recitation count to keep.

**Start:** {{ $commitment->starts_on->format('F j, Y') }}
@else
You made a commitment to accumulate **{{ number_format($commitment->target_count) }}** recitations of **{{ $commitment->mantraDisplayName() }}**.

**Start:** {{ $commitment->starts_on->format('F j, Y') }}  
**Completion:** {{ $commitment->ends_on->format('F j, Y') }}  
**Daily target:** approximately {{ number_format($commitment->dailyTarget()) }} recitations
@endif

Each day until this commitment ends, we will email the prayer requests. Read them, then click Dedicate to confirm today’s practice. You may opt out from that email.

Please use the private link below to confirm this email and record your practice.

<x-mail::button :url="$manageUrl">
Open your practice page
</x-mail::button>

This link is private. Please do not share it.

With care,<br>
{{ config('app.name') }}
</x-mail::message>

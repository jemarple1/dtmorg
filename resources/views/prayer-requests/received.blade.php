<x-layout title="Prayer request received">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Your prayer request has been received.</h1>
        <hr class="page-rule">
        <p>It will be reviewed before it appears publicly or is shared with practitioners. May the aspirations offered here meet with kindness.</p>
        @if (session('daily_reports'))
            <p class="mt-4">Each day after this request is approved, we will email you how many mantras were dedicated toward it. Those messages stay private, and each one includes a link to opt out.</p>
        @endif
        <p class="mt-6"><a href="{{ route('home') }}" class="btn-secondary">Return home</a></p>
    </div>
</x-layout>

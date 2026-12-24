<x-layout title="Prayer Requests" description="Public prayer requests offered for dedication of merit.">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Prayer Requests</h1>
        <hr class="page-rule">
        <p>These requests come first. Read them, dedicate your practice, and submit a request of your own. A request may be for a person, a place, a group, or another sincere intention.</p>
        <p class="mt-3"><a href="{{ route('prayer-requests.create') }}" class="btn-primary">Submit a Prayer Request</a></p>
        <x-prayer-request-table :prayer-requests="$prayerRequests" />
        <div class="mt-8">{{ $prayerRequests->links() }}</div>
    </div>
</x-layout>

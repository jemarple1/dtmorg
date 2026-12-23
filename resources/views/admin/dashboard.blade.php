<x-admin-layout title="Dashboard">
    <h1 class="text-4xl text-space">Dashboard</h1>
    <dl class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="surface px-4 py-5"><dt class="text-sm text-muted">Total commitments</dt><dd class="mt-1 text-3xl">{{ number_format($stats['commitments']) }}</dd></div>
        <div class="surface px-4 py-5"><dt class="text-sm text-muted">Active commitments</dt><dd class="mt-1 text-3xl">{{ number_format($stats['active']) }}</dd></div>
        <div class="surface px-4 py-5"><dt class="text-sm text-muted">Completed commitments</dt><dd class="mt-1 text-3xl">{{ number_format($stats['completed']) }}</dd></div>
        <div class="surface px-4 py-5"><dt class="text-sm text-muted">Reported accumulations</dt><dd class="mt-1 text-3xl">{{ number_format($stats['accumulated']) }}</dd></div>
        <div class="surface px-4 py-5"><dt class="text-sm text-muted">Prayer requests</dt><dd class="mt-1 text-3xl">{{ number_format($stats['prayers']) }}</dd></div>
        <div class="surface px-4 py-5"><dt class="text-sm text-muted">Pending requests</dt><dd class="mt-1 text-3xl">{{ number_format($stats['pending']) }}</dd></div>
        <div class="surface px-4 py-5"><dt class="text-sm text-muted">Dedications</dt><dd class="mt-1 text-3xl">{{ number_format($stats['dedications']) }}</dd></div>
        <div class="surface px-4 py-5"><dt class="text-sm text-muted">Emails sent / failed</dt><dd class="mt-1 text-3xl">{{ number_format($stats['emails_sent']) }} / {{ number_format($stats['emails_failed']) }}</dd></div>
    </dl>
</x-admin-layout>

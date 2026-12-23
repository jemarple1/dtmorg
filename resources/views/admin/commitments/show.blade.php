<x-admin-layout title="Commitment">
    <h1 class="text-4xl text-space">{{ $commitment->mantraDisplayName() }}</h1>
    <p class="mt-3">Status: {{ $commitment->status->label() }}</p>
    <p>Accumulated: {{ number_format($commitment->accumulated_count) }} / {{ number_format($commitment->target_count) }}</p>
    <p>Dates: {{ $commitment->starts_on->toDateString() }} – {{ $commitment->ends_on->toDateString() }}</p>
    <p class="mt-2 text-sm text-muted">Email is stored privately and is not displayed here in full.</p>
    <div class="mt-6 flex gap-3">
        <form method="POST" action="{{ route('admin.commitments.pause', $commitment) }}">@csrf<button class="btn-secondary">Pause</button></form>
        <form method="POST" action="{{ route('admin.commitments.cancel', $commitment) }}">@csrf<button class="btn-quiet">Cancel</button></form>
    </div>
</x-admin-layout>

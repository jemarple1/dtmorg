<x-admin-layout title="Commitments">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-4xl text-space">Commitments</h1>
        <a href="{{ route('admin.commitments.export') }}" class="btn-secondary">Export CSV</a>
    </div>
    <form class="mt-6 flex flex-wrap gap-3">
        <input class="field max-w-xs" name="q" value="{{ request('q') }}" placeholder="Search email or mantra">
        <select class="field max-w-xs" name="status">
            <option value="">All statuses</option>
            @foreach (\App\CommitmentStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <button class="btn-secondary">Filter</button>
    </form>
    <div class="mt-8 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead><tr class="border-b"><th class="py-2">Mantra</th><th>Progress</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($commitments as $commitment)
                <tr class="border-b border-[#e4dccf]">
                    <td class="py-3">{{ $commitment->mantraDisplayName() }}</td>
                    <td>{{ number_format($commitment->accumulated_count) }} / {{ number_format($commitment->target_count) }}</td>
                    <td>{{ $commitment->status->label() }}</td>
                    <td class="text-right"><a href="{{ route('admin.commitments.show', $commitment) }}">View</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $commitments->links() }}</div>
</x-admin-layout>

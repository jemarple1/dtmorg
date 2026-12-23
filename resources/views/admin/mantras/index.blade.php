<x-admin-layout title="Mantras">
    <div class="flex items-center justify-between">
        <h1 class="text-4xl text-space">Mantras</h1>
        <a href="{{ route('admin.mantras.create') }}" class="btn-primary">Add mantra</a>
    </div>
    <div class="mt-8 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead><tr class="border-b"><th class="py-2">Name</th><th>Order</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($mantras as $mantra)
                <tr class="border-b border-[#e4dccf]">
                    <td class="py-3">{{ $mantra->name }}</td>
                    <td>{{ $mantra->sort_order }}</td>
                    <td>{{ $mantra->is_active ? 'Active' : 'Inactive' }}</td>
                    <td class="text-right"><a href="{{ route('admin.mantras.edit', $mantra) }}">Edit</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-admin-layout>

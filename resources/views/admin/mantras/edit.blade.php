<x-admin-layout title="Edit mantra">
    <h1 class="text-4xl text-space">Edit mantra</h1>
    <form method="POST" action="{{ route('admin.mantras.update', $mantra) }}" enctype="multipart/form-data" class="surface mt-8 grid max-w-2xl gap-4 px-5 py-6">
        @csrf
        @method('PUT')
        @include('admin.mantras.form', ['mantra' => $mantra])
        <button class="btn-primary">Update</button>
    </form>
    <form method="POST" action="{{ route('admin.mantras.destroy', $mantra) }}" class="mt-4">
        @csrf
        @method('DELETE')
        <button class="btn-quiet">Deactivate</button>
    </form>
</x-admin-layout>

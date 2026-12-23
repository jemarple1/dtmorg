<x-admin-layout title="Add mantra">
    <h1 class="text-4xl text-space">Add mantra</h1>
    <form method="POST" action="{{ route('admin.mantras.store') }}" enctype="multipart/form-data" class="surface mt-8 grid max-w-2xl gap-4 px-5 py-6">
        @csrf
        @include('admin.mantras.form')
        <button class="btn-primary">Save</button>
    </form>
</x-admin-layout>

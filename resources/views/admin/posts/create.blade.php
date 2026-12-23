<x-admin-layout title="New post">
    <h1 class="text-4xl text-space">New post</h1>
    <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="surface mt-8 grid max-w-2xl gap-4 px-5 py-6">
        @csrf
        @include('admin.posts.form')
        <button class="btn-primary">Save</button>
    </form>
</x-admin-layout>

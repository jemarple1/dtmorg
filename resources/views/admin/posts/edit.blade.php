<x-admin-layout title="Edit post">
    <h1 class="text-4xl text-space">Edit post</h1>
    <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data" class="surface mt-8 grid max-w-2xl gap-4 px-5 py-6">
        @csrf
        @method('PUT')
        @include('admin.posts.form', ['post' => $post])
        <button class="btn-primary">Update</button>
    </form>
</x-admin-layout>

@props(['title' => 'Administration'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Admin</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="site-shell antialiased">
    <div class="min-h-screen md:grid md:grid-cols-[16rem_1fr]">
        <aside class="border-b border-[#e4dccf] bg-space-deep px-5 py-6 text-water md:border-b-0 md:border-r">
            <a href="{{ route('admin.dashboard') }}" class="font-display text-2xl">Dedication Admin</a>
            <nav class="mt-8 grid gap-3 text-sm">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.mantras.index') }}">Mantras</a>
                <a href="{{ route('admin.commitments.index') }}">Commitments</a>
                <a href="{{ route('admin.prayer-requests.index') }}">Prayer Requests</a>
                <a href="{{ route('admin.dedications.index') }}">Dedications</a>
                <a href="{{ route('admin.accumulations.index') }}">Unaffiliated accumulations</a>
                <a href="{{ route('admin.posts.index') }}">Social Queue</a>
                <a href="{{ route('admin.emails.index') }}">Email</a>
                <a href="{{ route('admin.settings.edit') }}">Settings</a>
                <a href="{{ route('home') }}">View site</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-8">
                @csrf
                <button class="text-sm text-earth-soft">Sign out</button>
            </form>
        </aside>
        <div class="px-5 py-8 md:px-10">
            @if (session('status'))
                <p class="mb-6 border border-air/30 bg-white px-4 py-3 text-air">{{ session('status') }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
</body>
</html>

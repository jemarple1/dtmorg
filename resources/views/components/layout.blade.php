@props([
    'title' => 'Dedicate the Merit',
    'description' => 'Prayer requests come first. Submit your practice, receive the requests by email each day, and dedicate the merit.',
    'canonical' => url()->current(),
    'image' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-K37NZWPR"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    @if ($image)
        <meta property="og:image" content="{{ $image }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ $image }}">
    @else
        <meta name="twitter:card" content="summary">
    @endif
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ $head ?? '' }}
</head>
<body class="site-shell">
    <a href="#content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:bg-white focus:px-3 focus:py-2">Skip to content</a>

    <div class="element-bar" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
    <header class="border-b-4 border-[#e0b43a] bg-[#1d4e89] text-[#fffdf8]" x-data="{ open: false }">
        <div class="mx-auto max-w-4xl px-4 py-4">
            <div class="flex items-baseline justify-between gap-4">
                <a href="{{ route('home') }}" class="font-display text-3xl text-[#fffdf8] no-underline">Dedicate the Merit</a>
                <button type="button" class="md:hidden text-[#f0d78a] underline" @click="open = !open" :aria-expanded="open.toString()" aria-controls="site-nav">Menu</button>
            </div>
            <nav id="site-nav" class="mt-3 flex-col gap-2 text-base md:flex md:flex-row md:flex-wrap md:gap-x-5" :class="open ? 'flex' : 'hidden md:flex'">
                <a href="{{ route('prayer-requests.index') }}" class="text-[#f0d78a]">Prayer Requests</a>
                <a href="{{ route('mantras.index') }}" class="text-[#fffdf8]">Practices</a>
                <a href="{{ route('custom-practices.index') }}" class="text-[#fffdf8]">User Practices</a>
                <a href="{{ route('community-updates.index') }}" class="text-[#fffdf8]">Community Updates</a>
                @auth
                    <a href="{{ route('account') }}" class="text-[#fffdf8]">Account</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-[#fffdf8]">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-[#fffdf8] underline">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-[#fffdf8]">Sign in</a>
                    <a href="{{ route('register') }}" class="text-[#f0d78a]">Create account</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="content">
        @if (session('status'))
            <div class="mx-auto mt-4 max-w-4xl px-4">
                <p class="border border-[#2f7a4d] bg-[#f3faf5] px-3 py-2">{{ session('status') }}</p>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="mt-12 border-t-4 border-[#2f7a4d] bg-[#12355c] text-[#fffdf8]">
        <div class="element-bar" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
        <div class="mx-auto max-w-4xl px-4 py-6 text-sm">
            <p class="font-display text-xl">Dedicate the Merit</p>
            <p class="mt-1 text-[#f0d78a]">Accumulate virtue. Dedicate the merit. Benefit all beings.</p>
            <p class="mt-3">
                <a href="{{ route('about') }}" class="text-[#fffdf8]">About</a> |
                <a href="{{ route('contact') }}" class="text-[#fffdf8]">Contact</a> |
                <a href="{{ route('privacy') }}" class="text-[#fffdf8]">Privacy Policy</a> |
                <a href="{{ route('terms') }}" class="text-[#fffdf8]">Terms of Service</a>
            </p>
            <p class="mt-3 text-[#d7e4f2]">This website is non-sectarian and open to all within the Vajrayana tradition. Mantra practices are taken from the sutras primarily, but one can use whatever text one practices regularly.</p>
            <p class="mt-2 text-[#d7e4f2]">This website records voluntary, user-reported practice. It does not verify spiritual merit or guarantee outcomes.</p>
        </div>
    </footer>
</body>
</html>

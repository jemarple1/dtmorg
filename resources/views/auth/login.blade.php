<x-layout title="Sign in">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Sign in</h1>
        <hr class="page-rule">
        <p>Sign in to track your commitments and manage your prayer requests. You may still make a commitment without an account.</p>
        <form method="POST" action="{{ route('login.store') }}" class="surface mt-6 grid max-w-md gap-5 px-4 py-5">
            @csrf
            <div>
                <label class="label" for="email">Email</label>
                <input class="field" id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input class="field" id="password" type="password" name="password" required>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>
            <button class="btn-primary" type="submit">Sign in</button>
        </form>
        <p class="mt-4">Need an account? <a href="{{ route('register') }}">Create one</a>.</p>
    </div>
</x-layout>

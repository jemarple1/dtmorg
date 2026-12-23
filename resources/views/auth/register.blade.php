<x-layout title="Create an account">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Create an account</h1>
        <hr class="page-rule">
        <p>An account lets you track commitments and manage prayer requests. Commitments made with the same email will be linked when you sign up.</p>
        <form method="POST" action="{{ route('register.store') }}" class="surface mt-6 grid max-w-md gap-5 px-4 py-5">
            @csrf
            <div>
                <label class="label" for="name">Name</label>
                <input class="field" id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="email">Email</label>
                <input class="field" id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input class="field" id="password" type="password" name="password" required>
                @error('password') <p class="mt-1 text-sm text-fire">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password_confirmation">Confirm password</label>
                <input class="field" id="password_confirmation" type="password" name="password_confirmation" required>
            </div>
            <button class="btn-primary" type="submit">Create account</button>
        </form>
        <p class="mt-4">Already have an account? <a href="{{ route('login') }}">Sign in</a>.</p>
    </div>
</x-layout>

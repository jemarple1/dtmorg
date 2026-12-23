<x-layout title="Contact">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Contact</h1>
        <hr class="page-rule">
        <form method="POST" action="{{ route('contact.store') }}" class="surface mt-6 grid gap-5 px-4 py-5">
            @csrf
            <x-honeypot />
            <div>
                <label class="label" for="name">Name</label>
                <input class="field" id="name" name="name" value="{{ old('name') }}" required>
            </div>
            <div>
                <label class="label" for="email">Email</label>
                <input class="field" id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div>
                <label class="label" for="message">Message</label>
                <textarea class="field" id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
            </div>
            <button class="btn-primary" type="submit">Send message</button>
        </form>
    </div>
</x-layout>

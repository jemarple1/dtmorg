<x-layout title="Commitment received">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-4xl text-space">Your commitment has been received.</h1>
        <hr class="page-rule">
        <p class="font-display text-2xl text-fire">May your practice bring benefit to all beings.</p>
        <table class="mt-6 w-full border border-[#c9bda8] bg-[#fbf8f1] text-left">
            <tbody>
                <tr class="border-b border-[#c9bda8]"><th class="px-3 py-2 font-normal">Mantra</th><td class="px-3 py-2">{{ $confirmation['mantra'] }}</td></tr>
                <tr class="border-b border-[#c9bda8]"><th class="px-3 py-2 font-normal">Commitment</th><td class="px-3 py-2">{{ number_format($confirmation['target']) }} recitations</td></tr>
                <tr><th class="px-3 py-2 font-normal">Daily target</th><td class="px-3 py-2">approximately {{ number_format($confirmation['daily']) }} recitations</td></tr>
            </tbody>
        </table>
        <p class="mt-6">A confirmation email is on its way with your private practice link. Please open that link to confirm your email.</p>
        <x-commitment-practice-flow :mantra-name="$confirmation['mantra']" />
        <p class="mt-6"><a href="{{ route('home') }}" class="btn-secondary">Return home</a></p>
    </div>
</x-layout>

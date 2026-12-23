<div class="share-box mt-6" x-data="{ copied: false }">
    <p class="font-display text-xl text-space">Share this request</p>
    <p class="mt-2 flex flex-wrap gap-x-4 gap-y-2">
        <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer">Facebook</a>
        <a href="{{ $xUrl }}" target="_blank" rel="noopener noreferrer">X</a>
        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
        <a href="{{ $emailUrl }}">Email</a>
        <button
            type="button"
            class="share-copy"
            @click="navigator.clipboard.writeText(@js($url)).then(() => copied = true)"
        >
            <span x-show="!copied">Copy link</span>
            <span x-show="copied" x-cloak>Link copied</span>
        </button>
    </p>
</div>

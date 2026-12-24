<?php

namespace App\View\Components;

use App\Models\PrayerRequest;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PrayerRequestShare extends Component
{
    public function __construct(public PrayerRequest $prayerRequest) {}

    public function render(): View|Closure|string
    {
        $url = $this->prayerRequest->shareUrl();
        $text = $this->prayerRequest->dedicationLine();

        return view('components.prayer-request-share', [
            'url' => $url,
            'facebookUrl' => 'https://www.facebook.com/sharer/sharer.php?u='.urlencode($url),
            'xUrl' => 'https://twitter.com/intent/tweet?url='.urlencode($url).'&text='.urlencode($text),
            'whatsappUrl' => 'https://wa.me/?text='.urlencode($text.' '.$url),
            'emailUrl' => 'mailto:?subject='.rawurlencode($text).'&body='.rawurlencode($text."\n\n".$url),
        ]);
    }
}

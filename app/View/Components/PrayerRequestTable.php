<?php

namespace App\View\Components;

use App\Models\PrayerRequest;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class PrayerRequestTable extends Component
{
    /**
     * @param  Collection<int, PrayerRequest>|iterable<int, PrayerRequest>  $prayerRequests
     */
    public function __construct(public iterable $prayerRequests) {}

    public function render(): View|Closure|string
    {
        return view('components.prayer-request-table');
    }
}

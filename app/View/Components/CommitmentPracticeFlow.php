<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CommitmentPracticeFlow extends Component
{
    public function __construct(public ?string $mantraName = null) {}

    public function practiceName(): string
    {
        return $this->mantraName ?: 'the mantra you choose';
    }

    public function chooseLine(): string
    {
        if ($this->mantraName) {
            return 'Choose '.$this->mantraName.' and a period of time. Your recitations during that period are the practice you offer.';
        }

        return 'Choose a mantra and a period of time. Your recitations during that period are the practice you offer.';
    }

    public function render(): View|Closure|string
    {
        return view('components.commitment-practice-flow');
    }
}

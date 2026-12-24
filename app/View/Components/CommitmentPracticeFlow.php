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
            return 'Submit your current commitment to '.$this->mantraName.', or start a new one.';
        }

        return 'Submit the practice you are already doing, or choose a mantra to begin.';
    }

    public function render(): View|Closure|string
    {
        return view('components.commitment-practice-flow');
    }
}

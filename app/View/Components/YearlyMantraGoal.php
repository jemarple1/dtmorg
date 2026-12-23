<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class YearlyMantraGoal extends Component
{
    public function __construct(
        public int $accumulated,
        public int $goal,
        public int $year,
        public ?string $mantraName = null,
        public bool $compact = false,
    ) {}

    public function percent(): int
    {
        if ($this->goal < 1) {
            return 0;
        }

        return (int) min(100, (int) round(($this->accumulated / $this->goal) * 100));
    }

    public function render(): View|Closure|string
    {
        return view('components.yearly-mantra-goal');
    }
}

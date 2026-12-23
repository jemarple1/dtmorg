<?php

namespace App\Services;

use App\Models\Commitment;
use App\Models\CommitmentAdjustment;
use App\Models\CommitmentProgress;
use App\Models\Mantra;
use Illuminate\Support\Collection;

class YearlyMantraAccumulation
{
    public const DEFAULT_GOAL = 1_080_000;

    public const SETTING_KEY = 'yearly_mantra_goal';

    public function __construct(private SettingStore $settings) {}

    public function goal(): int
    {
        return max(1, (int) $this->settings->get(self::SETTING_KEY, self::DEFAULT_GOAL));
    }

    public function year(): int
    {
        return (int) now()->year;
    }

    /**
     * @return array{goal: int, accumulated: int, remaining: int, percent: int, year: int}
     */
    public function forMantra(Mantra $mantra): array
    {
        return $this->summary($this->totalsByMantraId()[$mantra->id] ?? 0);
    }

    /**
     * @param  Collection<int, Mantra>  $mantras
     * @return array<int, array{goal: int, accumulated: int, remaining: int, percent: int, year: int}>
     */
    public function forMantras(Collection $mantras): array
    {
        $totals = $this->totalsByMantraId();
        $summaries = [];

        foreach ($mantras as $mantra) {
            $summaries[$mantra->id] = $this->summary($totals[$mantra->id] ?? 0);
        }

        return $summaries;
    }

    /**
     * @return array<int, int>
     */
    public function totalsByMantraId(): array
    {
        $start = now()->startOfYear();
        $end = now()->endOfYear();
        $totals = [];

        $progressTotals = CommitmentProgress::query()
            ->join('commitments', 'commitments.id', '=', 'commitment_progress.commitment_id')
            ->whereBetween('commitment_progress.recorded_at', [$start, $end])
            ->groupBy('commitments.mantra_id')
            ->selectRaw('commitments.mantra_id as mantra_id, sum(commitment_progress.amount) as total')
            ->pluck('total', 'mantra_id');

        foreach ($progressTotals as $mantraId => $total) {
            $totals[(int) $mantraId] = (int) $total;
        }

        $adjustmentTotals = CommitmentAdjustment::query()
            ->join('commitments', 'commitments.id', '=', 'commitment_adjustments.commitment_id')
            ->whereBetween('commitment_adjustments.created_at', [$start, $end])
            ->groupBy('commitments.mantra_id')
            ->selectRaw('commitments.mantra_id as mantra_id, sum(commitment_adjustments.new_total - commitment_adjustments.previous_total) as total')
            ->pluck('total', 'mantra_id');

        foreach ($adjustmentTotals as $mantraId => $total) {
            $totals[(int) $mantraId] = ($totals[(int) $mantraId] ?? 0) + (int) $total;
        }

        $untrackedTotals = Commitment::query()
            ->whereDoesntHave('progressEntries')
            ->whereDoesntHave('adjustments')
            ->where('accumulated_count', '>', 0)
            ->whereBetween('starts_on', [$start->toDateString(), $end->toDateString()])
            ->groupBy('mantra_id')
            ->selectRaw('mantra_id, sum(accumulated_count) as total')
            ->pluck('total', 'mantra_id');

        foreach ($untrackedTotals as $mantraId => $total) {
            $totals[(int) $mantraId] = ($totals[(int) $mantraId] ?? 0) + (int) $total;
        }

        return array_map(fn (int $total): int => max(0, $total), $totals);
    }

    /**
     * @return array{goal: int, accumulated: int, remaining: int, percent: int, year: int}
     */
    private function summary(int $accumulated): array
    {
        $goal = $this->goal();

        return [
            'goal' => $goal,
            'accumulated' => $accumulated,
            'remaining' => max(0, $goal - $accumulated),
            'percent' => (int) min(100, (int) round(($accumulated / $goal) * 100)),
            'year' => $this->year(),
        ];
    }
}

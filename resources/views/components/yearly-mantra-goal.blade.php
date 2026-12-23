<div @class(['yearly-goal', 'yearly-goal-compact' => $compact])>
    <p class="yearly-goal-kicker">{{ $year }} community goal{{ $mantraName ? ' · '.$mantraName : '' }}</p>
    <p class="yearly-goal-count">{{ number_format($accumulated) }} <span>of {{ number_format($goal) }}</span></p>
    <div class="progress-track mt-2" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $goal }}" aria-valuenow="{{ $accumulated }}" aria-label="{{ $year }} community accumulation">
        <div class="progress-fill" style="width: {{ $percent() }}%"></div>
    </div>
    <p class="mt-2 text-sm text-muted">{{ $percent() }}% of this year’s shared accumulation for {{ $mantraName ?? 'this mantra' }}.</p>
</div>

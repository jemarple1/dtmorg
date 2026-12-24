<?php

namespace App\Models;

use App\CommitmentStatus;
use App\ReminderFrequency;
use Database\Factories\CommitmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'uuid',
    'user_id',
    'management_token_hash',
    'email',
    'email_hash',
    'name',
    'mantra_id',
    'custom_mantra_name',
    'target_count',
    'accumulated_count',
    'starts_on',
    'ends_on',
    'timezone',
    'reminder_frequency',
    'reminder_interval_days',
    'reminder_time',
    'reminders_paused',
    'reminders_unsubscribed_at',
    'email_confirmed_at',
    'dedication_intention',
    'prayer_request_id',
    'receive_prayer_requests',
    'status',
    'last_reminder_sent_at',
    'next_reminder_at',
    'completed_at',
    'cancelled_at',
])]
#[Hidden(['email', 'management_token_hash', 'email_hash'])]
class Commitment extends Model
{
    /** @use HasFactory<CommitmentFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Commitment $commitment): void {
            $commitment->uuid ??= (string) Str::uuid();
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email' => 'encrypted',
            'target_count' => 'integer',
            'accumulated_count' => 'integer',
            'starts_on' => 'date',
            'ends_on' => 'date',
            'reminder_frequency' => ReminderFrequency::class,
            'reminder_interval_days' => 'integer',
            'reminders_paused' => 'boolean',
            'reminders_unsubscribed_at' => 'datetime',
            'email_confirmed_at' => 'datetime',
            'receive_prayer_requests' => 'boolean',
            'status' => CommitmentStatus::class,
            'last_reminder_sent_at' => 'datetime',
            'next_reminder_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Mantra, $this>
     */
    public function mantra(): BelongsTo
    {
        return $this->belongsTo(Mantra::class);
    }

    /**
     * @return BelongsTo<PrayerRequest, $this>
     */
    public function prayerRequest(): BelongsTo
    {
        return $this->belongsTo(PrayerRequest::class);
    }

    /**
     * @return HasMany<CommitmentProgress, $this>
     */
    public function progressEntries(): HasMany
    {
        return $this->hasMany(CommitmentProgress::class);
    }

    /**
     * @return HasMany<CommitmentAdjustment, $this>
     */
    public function adjustments(): HasMany
    {
        return $this->hasMany(CommitmentAdjustment::class);
    }

    /**
     * @return HasMany<MeritDedication, $this>
     */
    public function dedications(): HasMany
    {
        return $this->hasMany(MeritDedication::class);
    }

    /**
     * @return HasMany<ReminderDispatch, $this>
     */
    public function reminderDispatches(): HasMany
    {
        return $this->hasMany(ReminderDispatch::class);
    }

    public function mantraDisplayName(): string
    {
        if ($this->mantra?->is_custom_option && filled($this->custom_mantra_name)) {
            return $this->custom_mantra_name;
        }

        return $this->mantra?->name ?? 'Mantra practice';
    }

    public function isDailyPractice(): bool
    {
        $this->loadMissing('mantra');

        return $this->mantra?->isDailyPractice() ?? false;
    }

    public function tracksRecitations(): bool
    {
        return ! $this->isDailyPractice();
    }

    public function remainingCount(): int
    {
        return max(0, $this->target_count - $this->accumulated_count);
    }

    public function dedicatedRecitations(): int
    {
        if (array_key_exists('dedicated_recitations', $this->attributes)) {
            return (int) $this->attributes['dedicated_recitations'];
        }

        return (int) $this->dedications()->sum('recitation_count');
    }

    public function unaffiliatedAccumulations(): int
    {
        return max(0, $this->accumulated_count - $this->dedicatedRecitations());
    }

    public function percentComplete(): int
    {
        if ($this->target_count < 1) {
            return 0;
        }

        return (int) min(100, floor(($this->accumulated_count / $this->target_count) * 100));
    }

    public function durationDays(): int
    {
        return max(1, $this->starts_on->diffInDays($this->ends_on) + 1);
    }

    public function dailyTarget(): int
    {
        if ($this->isDailyPractice()) {
            return 0;
        }

        return (int) max(1, (int) ceil($this->target_count / $this->durationDays()));
    }

    public function suggestedDailyAmount(): int
    {
        if ($this->isDailyPractice()) {
            return 0;
        }

        return min($this->dailyTarget(), $this->remainingCount());
    }

    public function hasRecordedProgressToday(): bool
    {
        return $this->todaysRecordedAmount() > 0;
    }

    public function todaysRecordedAmount(): int
    {
        $timezone = $this->timezone ?: 'UTC';

        return (int) $this->progressEntries()
            ->whereBetween('recorded_at', [
                now($timezone)->startOfDay()->utc(),
                now($timezone)->endOfDay()->utc(),
            ])
            ->sum('amount');
    }

    public function isComplete(): bool
    {
        if ($this->status === CommitmentStatus::Completed) {
            return true;
        }

        if ($this->isDailyPractice()) {
            return $this->ends_on->endOfDay()->lt(now());
        }

        return $this->accumulated_count >= $this->target_count;
    }

    public function canReceiveReminders(): bool
    {
        return $this->status === CommitmentStatus::Active
            && $this->email_confirmed_at !== null
            && ! $this->reminders_paused
            && $this->reminders_unsubscribed_at === null
            && $this->ends_on->endOfDay()->gte(now());
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('status', CommitmentStatus::Active);
    }

    #[Scope]
    protected function dueForReminder(Builder $query): Builder
    {
        return $query
            ->where('status', CommitmentStatus::Active)
            ->whereNotNull('email_confirmed_at')
            ->where('reminders_paused', false)
            ->whereNull('reminders_unsubscribed_at')
            ->whereDate('ends_on', '>=', now()->toDateString())
            ->whereNotNull('next_reminder_at')
            ->where('next_reminder_at', '<=', now());
    }
}

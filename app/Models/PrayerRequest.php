<?php

namespace App\Models;

use App\PrayerIntention;
use App\PrayerRequestStatus;
use App\PrayerSubject;
use Database\Factories\PrayerRequestFactory;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'uuid',
    'user_id',
    'slug',
    'title',
    'subject_type',
    'need',
    'description',
    'intention',
    'intention_phrase',
    'mantra_id',
    'custom_mantra_name',
    'dedication_instructions',
    'name',
    'person_name',
    'passed_on',
    'location',
    'recitation_goal',
    'photo_path',
    'email',
    'email_hash',
    'display_preference',
    'consent_to_publish',
    'status',
    'is_featured',
    'approved_at',
    'fulfilled_at',
    'archived_at',
    'distributed_at',
    'last_dedication_report_on',
    'dedication_reports_unsubscribed_at',
])]
#[Hidden(['email', 'email_hash'])]
class PrayerRequest extends Model
{
    /** @use HasFactory<PrayerRequestFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (PrayerRequest $prayerRequest): void {
            $prayerRequest->uuid ??= (string) Str::uuid();
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email' => 'encrypted',
            'intention' => PrayerIntention::class,
            'subject_type' => PrayerSubject::class,
            'consent_to_publish' => 'boolean',
            'status' => PrayerRequestStatus::class,
            'is_featured' => 'boolean',
            'approved_at' => 'datetime',
            'fulfilled_at' => 'datetime',
            'archived_at' => 'datetime',
            'distributed_at' => 'datetime',
            'last_dedication_report_on' => 'date',
            'dedication_reports_unsubscribed_at' => 'datetime',
            'passed_on' => 'date',
            'recitation_goal' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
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
     * @return HasMany<MeritDedication, $this>
     */
    public function dedications(): HasMany
    {
        return $this->hasMany(MeritDedication::class);
    }

    /**
     * @return HasOne<PrayerRequestPhoto, $this>
     */
    public function photo(): HasOne
    {
        return $this->hasOne(PrayerRequestPhoto::class);
    }

    public function isPubliclyVisible(): bool
    {
        return in_array($this->status, [PrayerRequestStatus::Approved, PrayerRequestStatus::Fulfilled], true)
            && $this->consent_to_publish;
    }

    public function attribution(): string
    {
        if ($this->display_preference === 'public' && filled($this->name)) {
            return Str::of($this->name)->before(' ')->toString();
        }

        return 'Anonymous';
    }

    public function mantraDisplayName(): string
    {
        if ($this->mantra?->is_custom_option && filled($this->custom_mantra_name)) {
            return $this->custom_mantra_name;
        }

        return $this->mantra?->name ?? 'Any sincere practice';
    }

    public function subjectName(): string
    {
        if (filled($this->person_name)) {
            return $this->person_name;
        }

        return $this->title;
    }

    public function needLabel(): string
    {
        if (filled($this->need)) {
            return $this->need;
        }

        return filled($this->description) ? Str::words($this->description, 6, '') : '';
    }

    public function intentionPhrase(): string
    {
        if (filled($this->intention_phrase)) {
            return $this->intention_phrase;
        }

        return $this->intention?->label() ?? '';
    }

    public function deathDateLabel(): ?string
    {
        if ($this->passed_on === null) {
            return null;
        }

        return 'died '.$this->passed_on->format('F j, Y');
    }

    public function dedicationLine(): string
    {
        return collect([
            $this->subjectName(),
            $this->needLabel(),
            $this->deathDateLabel(),
            $this->intentionPhrase(),
        ])->filter()->implode(', ');
    }

    public function dedicatedRecitations(): int
    {
        return (int) $this->dedications()->sum('recitation_count');
    }

    public function dedicatedCount(): int
    {
        return (int) ($this->dedicated_recitations ?? $this->dedicatedRecitations());
    }

    public function hasRecitationGoal(): bool
    {
        return $this->recitation_goal !== null && $this->recitation_goal > 0;
    }

    public function goalProgressPercent(): int
    {
        if (! $this->hasRecitationGoal()) {
            return 0;
        }

        return (int) min(100, (int) round(($this->dedicatedCount() / $this->recitation_goal) * 100));
    }

    public function hasPersonDetails(): bool
    {
        return filled($this->person_name) || $this->passed_on !== null || filled($this->location);
    }

    public function photoUrl(): ?string
    {
        if (! filled($this->photo_path)) {
            return null;
        }

        return route('prayer-requests.photo', $this);
    }

    public function shareUrl(): string
    {
        return route('prayer-requests.show', $this);
    }

    public function dedicatedRecitationsOn(DateTimeInterface $date): int
    {
        return (int) $this->dedications()
            ->whereDate('created_at', $date)
            ->sum('recitation_count');
    }

    public function canReceiveDedicationReports(): bool
    {
        return filled($this->email)
            && $this->dedication_reports_unsubscribed_at === null
            && in_array($this->status, [PrayerRequestStatus::Approved, PrayerRequestStatus::Fulfilled], true);
    }

    #[Scope]
    protected function publiclyVisible(Builder $query): Builder
    {
        return $query
            ->whereIn('status', [PrayerRequestStatus::Approved, PrayerRequestStatus::Fulfilled])
            ->where('consent_to_publish', true);
    }

    #[Scope]
    protected function orderedForChosenMantra(Builder $query, ?int $mantraId): Builder
    {
        if ($mantraId !== null) {
            $query->orderByRaw('case when mantra_id = ? then 0 else 1 end', [$mantraId]);
        }

        return $query->latest('approved_at')->orderByDesc('id');
    }

    #[Scope]
    protected function dueForDedicationReport(Builder $query, string $reportDate): Builder
    {
        return $query
            ->whereIn('status', [PrayerRequestStatus::Approved, PrayerRequestStatus::Fulfilled])
            ->whereNotNull('email')
            ->whereNull('dedication_reports_unsubscribed_at')
            ->where(function (Builder $query) use ($reportDate): void {
                $query->whereNull('last_dedication_report_on')
                    ->orWhereDate('last_dedication_report_on', '<', $reportDate);
            });
    }
}

<?php

namespace App\Actions;

use App\DedicationVisibility;
use App\Models\Mantra;
use App\Models\MeritDedication;
use App\Models\PrayerRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RecordPracticeDedicationAction
{
    public function __construct(private RecordDedicationAction $record) {}

    /**
     * @param  array<string, mixed>  $data
     * @return Collection<int, MeritDedication>
     */
    public function handle(Mantra $practice, array $data): Collection
    {
        $prayerRequests = PrayerRequest::query()
            ->publiclyVisible()
            ->orderedForChosenMantra($practice->id)
            ->get();

        $payload = [
            'mantra_id' => $practice->id,
            'custom_mantra_name' => $data['custom_mantra_name'] ?? null,
            'recitation_count' => $data['recitation_count'] ?? 1,
            'message' => $data['message'] ?? null,
            'name' => $data['name'] ?? null,
            'visibility' => $data['visibility'] ?? DedicationVisibility::Anonymous->value,
        ];

        return DB::transaction(function () use ($prayerRequests, $payload): Collection {
            if ($prayerRequests->isEmpty()) {
                return collect([$this->record->handle($payload)]);
            }

            return $prayerRequests->map(
                fn (PrayerRequest $prayerRequest): MeritDedication => $this->record->handle($payload, $prayerRequest),
            );
        });
    }
}

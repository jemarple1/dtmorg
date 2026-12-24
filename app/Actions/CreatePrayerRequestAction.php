<?php

namespace App\Actions;

use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\PrayerRequestStatus;
use App\Services\CommitmentTokenService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class CreatePrayerRequestAction
{
    public function __construct(private StorePrayerRequestPhotoAction $storePhoto) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(array $data): PrayerRequest
    {
        $mantra = isset($data['mantra_id']) ? Mantra::query()->find($data['mantra_id']) : null;
        $photo = $data['photo'] ?? null;
        unset($data['photo'], $data['subject_name'], $data['anonymous'], $data['has_died']);
        $baseSlug = Str::slug($data['title']);
        $slug = $baseSlug !== '' ? $baseSlug : 'prayer-request';
        $suffix = 1;

        while (PrayerRequest::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        $email = filled($data['email'] ?? null) ? strtolower(trim($data['email'])) : null;

        $prayerRequest = PrayerRequest::query()->create([
            'user_id' => $data['user_id'] ?? null,
            'slug' => $slug,
            'title' => $data['title'],
            'subject_type' => $data['subject_type'] ?? null,
            'need' => $data['need'] ?? null,
            'description' => $data['description'] ?? '',
            'intention' => $data['intention'],
            'intention_phrase' => $data['intention_phrase'] ?? null,
            'mantra_id' => $mantra?->id,
            'custom_mantra_name' => $mantra?->is_custom_option ? ($data['custom_mantra_name'] ?? null) : null,
            'dedication_instructions' => $data['dedication_instructions'] ?? null,
            'name' => $data['name'] ?? null,
            'person_name' => $data['person_name'] ?? null,
            'passed_on' => $data['passed_on'] ?? null,
            'location' => $data['location'] ?? null,
            'recitation_goal' => $data['recitation_goal'] ?? null,
            'photo_path' => null,
            'email' => $email,
            'email_hash' => $email ? CommitmentTokenService::hashEmail($email) : null,
            'display_preference' => $data['display_preference'],
            'consent_to_publish' => (bool) $data['consent_to_publish'],
            'status' => PrayerRequestStatus::Pending,
        ]);

        if ($photo instanceof UploadedFile) {
            $this->storePhoto->handle($prayerRequest, $photo);
        }

        return $prayerRequest->refresh();
    }
}

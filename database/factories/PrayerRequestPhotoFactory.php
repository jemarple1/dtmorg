<?php

namespace Database\Factories;

use App\Models\PrayerRequest;
use App\Models\PrayerRequestPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PrayerRequestPhoto>
 */
class PrayerRequestPhotoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $pixel = base64_decode('R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==', true);

        return [
            'prayer_request_id' => PrayerRequest::factory(),
            'mime' => 'image/gif',
            'data' => base64_encode($pixel === false ? 'photo' : $pixel),
        ];
    }
}

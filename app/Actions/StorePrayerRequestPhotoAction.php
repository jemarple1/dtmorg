<?php

namespace App\Actions;

use App\Models\PrayerRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StorePrayerRequestPhotoAction
{
    public function handle(PrayerRequest $prayerRequest, UploadedFile $photo): void
    {
        if (filled($prayerRequest->photo_path)) {
            Storage::disk('public')->delete($prayerRequest->photo_path);
        }

        $extension = $photo->guessExtension() ?: 'jpg';
        $path = 'prayer-requests/'.Str::uuid().'.'.$extension;

        Storage::disk('public')->put($path, $photo->get());

        $prayerRequest->photo()->updateOrCreate(
            ['prayer_request_id' => $prayerRequest->id],
            [
                'mime' => $photo->getMimeType() ?: 'image/jpeg',
                'data' => base64_encode($photo->get()),
            ],
        );

        $prayerRequest->update([
            'photo_path' => $path,
        ]);
    }
}

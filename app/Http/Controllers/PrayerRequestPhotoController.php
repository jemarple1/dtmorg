<?php

namespace App\Http\Controllers;

use App\Models\PrayerRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrayerRequestPhotoController extends Controller
{
    public function __invoke(PrayerRequest $prayerRequest): Response|StreamedResponse
    {
        abort_unless(
            $prayerRequest->isPubliclyVisible() || request()->user()?->isAdmin(),
            404,
        );

        $photo = $prayerRequest->photo;

        if ($photo !== null) {
            return response($photo->binary(), 200, [
                'Content-Type' => $photo->mime,
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        abort_unless(
            filled($prayerRequest->photo_path) && Storage::disk('public')->exists($prayerRequest->photo_path),
            404,
        );

        return Storage::disk('public')->response($prayerRequest->photo_path);
    }
}

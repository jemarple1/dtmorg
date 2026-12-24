<?php

namespace App\Http\Controllers;

use App\Models\CustomPractice;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\Models\SocialPost;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            route('home'),
            route('dedicate.index'),
            route('mantras.index'),
            route('prayer-requests.index'),
            route('prayer-requests.create'),
            route('community-updates.index'),
            route('custom-practices.index'),
            route('register'),
            route('about'),
            route('contact'),
            route('privacy'),
            route('terms'),
        ]);

        Mantra::query()->active()->ordered()->each(function (Mantra $mantra) use ($urls): void {
            $urls->push(route('mantras.show', $mantra));
        });

        PrayerRequest::query()->publiclyVisible()->each(function (PrayerRequest $prayerRequest) use ($urls): void {
            $urls->push(route('prayer-requests.show', $prayerRequest));
        });

        SocialPost::query()->published()->each(function (SocialPost $post) use ($urls): void {
            $urls->push(route('community-updates.show', $post));
        });

        CustomPractice::query()->active()->each(function (CustomPractice $practice) use ($urls): void {
            $urls->push(route('custom-practices.show', $practice));
        });

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}

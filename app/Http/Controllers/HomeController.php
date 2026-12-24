<?php

namespace App\Http\Controllers;

use App\CommitmentStatus;
use App\Models\Commitment;
use App\Models\CustomPractice;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\Models\SocialPost;
use App\PracticeCategory;
use App\Services\SettingStore;
use App\Services\YearlyMantraAccumulation;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(SettingStore $settings, YearlyMantraAccumulation $yearlyAccumulation): View
    {
        $websitePractices = Mantra::query()->active()->websiteSupplied()->ordered()->get();
        $mantras = $websitePractices
            ->where('category', PracticeCategory::Mantra)
            ->where('is_custom_option', false)
            ->values();
        $userPractices = CustomPractice::query()
            ->active()
            ->with('mantra')
            ->orderedByLikes()
            ->get();

        return view('home', [
            'stats' => [
                'mantras' => (int) Commitment::query()->sum('accumulated_count'),
                'active' => Commitment::query()->where('status', CommitmentStatus::Active)->count(),
                'prayers' => PrayerRequest::query()->count(),
                'completed' => Commitment::query()->where('status', CommitmentStatus::Completed)->count(),
            ],
            'dailyPractice' => $websitePractices->first(
                fn (Mantra $practice): bool => $practice->category === PracticeCategory::Daily,
            ),
            'foundationalPractices' => $websitePractices
                ->where('category', PracticeCategory::Foundational)
                ->values(),
            'offeringPractices' => $websitePractices
                ->where('category', PracticeCategory::Offering)
                ->values(),
            'mantras' => $mantras,
            'openUserPractices' => $userPractices->where('requires_transmission', false)->values(),
            'transmissionUserPractices' => $userPractices->where('requires_transmission', true)->values(),
            'yearlyGoals' => $yearlyAccumulation->forMantras($mantras),
            'prayerRequests' => PrayerRequest::query()
                ->publiclyVisible()
                ->with('mantra')
                ->withSum('dedications as dedicated_recitations', 'recitation_count')
                ->latest('approved_at')
                ->limit(10)
                ->get(),
            'updates' => SocialPost::query()
                ->published()
                ->latest('published_at')
                ->limit(3)
                ->get(),
            'dedicationStatement' => $settings->get(
                'dedication_statement',
                'Through this virtue, may all beings attain happiness and the causes of happiness. May they be free from suffering and the causes of suffering.',
            ),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Actions\CreateDailyPracticeSignupAction;
use App\Actions\RecordPracticeDedicationAction;
use App\Http\Requests\StoreDailyPracticeSignupRequest;
use App\Http\Requests\StorePracticeDedicationRequest;
use App\MantraSection;
use App\Models\CustomPractice;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\PracticeCategory;
use App\Services\YearlyMantraAccumulation;
use App\Support\DedicationText;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DedicatePracticeController extends Controller
{
    public function index(YearlyMantraAccumulation $yearlyAccumulation): View
    {
        $websitePractices = Mantra::query()->active()->websiteSupplied()->ordered()->get();
        $userPractices = CustomPractice::query()
            ->active()
            ->with('mantra')
            ->orderedByLikes()
            ->get();

        $mantras = $websitePractices
            ->where('category', PracticeCategory::Mantra)
            ->where('is_custom_option', false)
            ->values();

        $yearlyMantras = $mantras->concat(
            $userPractices->pluck('mantra')->filter(),
        );

        return view('dedicate.index', [
            'dailyPractice' => $websitePractices->first(
                fn (Mantra $practice): bool => $practice->category === PracticeCategory::Daily,
            ),
            'foundationalPractices' => $websitePractices
                ->where('category', PracticeCategory::Foundational)
                ->values(),
            'offeringPractices' => $websitePractices
                ->where('category', PracticeCategory::Offering)
                ->values(),
            'sections' => collect(MantraSection::cases())->mapWithKeys(
                fn (MantraSection $section) => [
                    $section->value => $mantras->where('section', $section)->values(),
                ],
            ),
            'customMantra' => $websitePractices->firstWhere('is_custom_option', true),
            'openUserPractices' => $userPractices->where('requires_transmission', false)->values(),
            'transmissionUserPractices' => $userPractices->where('requires_transmission', true)->values(),
            'yearlyGoals' => $yearlyAccumulation->forMantras($yearlyMantras),
        ]);
    }

    public function show(Mantra $mantra): View
    {
        abort_unless($mantra->is_active, 404);

        $mantra->loadMissing('customPractice');

        if ($mantra->isDailyPractice()) {
            return view('dedicate.daily', [
                'practice' => $mantra,
            ]);
        }

        $prayerRequests = PrayerRequest::query()
            ->publiclyVisible()
            ->with('mantra')
            ->orderedForChosenMantra($mantra->id)
            ->get();

        return view('dedicate.show', [
            'practice' => $mantra,
            'prayerRequests' => $prayerRequests,
            'dedicationText' => DedicationText::forPractice($mantra, $prayerRequests),
        ]);
    }

    public function storeDaily(
        StoreDailyPracticeSignupRequest $request,
        CreateDailyPracticeSignupAction $signup,
    ): RedirectResponse {
        $result = $signup->handle($request->signupData());

        return redirect()
            ->route('commitments.confirmation')
            ->with('commitment_confirmation', [
                'name' => $result['commitment']->name,
                'mantra' => $result['commitment']->mantraDisplayName(),
                'mantra_slug' => $result['commitment']->mantra?->slug,
                'target' => $result['commitment']->target_count,
                'daily' => $result['commitment']->dailyTarget(),
                'is_daily_practice' => true,
                'receive_prayer_requests' => $result['commitment']->receive_prayer_requests,
            ]);
    }

    public function store(
        StorePracticeDedicationRequest $request,
        Mantra $mantra,
        RecordPracticeDedicationAction $record,
    ): RedirectResponse {
        abort_unless($mantra->is_active, 404);
        abort_if($mantra->isDailyPractice(), 404);

        $dedications = $record->handle($mantra, $request->validated());

        return redirect()
            ->route('dedicate.offered', $mantra)
            ->with('practice_dedication', [
                'practice' => $mantra->name,
                'count' => $dedications->count(),
                'prayer_request_ids' => $dedications->pluck('prayer_request_id')->filter()->values()->all(),
            ]);
    }

    public function offered(Mantra $mantra): View|RedirectResponse
    {
        abort_unless($mantra->is_active, 404);

        $confirmation = session('practice_dedication');

        if (! is_array($confirmation)) {
            return redirect()->route('dedicate.show', $mantra);
        }

        $prayerRequests = PrayerRequest::query()
            ->publiclyVisible()
            ->whereIn('id', $confirmation['prayer_request_ids'] ?? [])
            ->orderedForChosenMantra($mantra->id)
            ->get();

        return view('dedicate.offered', [
            'practice' => $mantra,
            'confirmation' => $confirmation,
            'prayerRequests' => $prayerRequests,
        ]);
    }
}

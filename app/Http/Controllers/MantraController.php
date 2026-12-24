<?php

namespace App\Http\Controllers;

use App\MantraSection;
use App\Models\CustomPractice;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\Services\YearlyMantraAccumulation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MantraController extends Controller
{
    public function index(YearlyMantraAccumulation $yearlyAccumulation): View
    {
        $websiteMantras = Mantra::query()->active()->websiteSupplied()->ordered()->get();
        $userPractices = CustomPractice::query()
            ->active()
            ->with('mantra')
            ->orderedByLikes()
            ->get();

        $yearlyMantras = $websiteMantras->concat(
            $userPractices->pluck('mantra')->filter(),
        );

        return view('mantras.index', [
            'sections' => collect(MantraSection::cases())->mapWithKeys(
                fn (MantraSection $section) => [
                    $section->value => $websiteMantras
                        ->where('section', $section)
                        ->where('is_custom_option', false)
                        ->values(),
                ],
            ),
            'customMantra' => $websiteMantras->firstWhere('is_custom_option', true),
            'openUserPractices' => $userPractices->where('requires_transmission', false)->values(),
            'transmissionUserPractices' => $userPractices->where('requires_transmission', true)->values(),
            'yearlyGoals' => $yearlyAccumulation->forMantras($yearlyMantras),
        ]);
    }

    public function show(Request $request, Mantra $mantra, YearlyMantraAccumulation $yearlyAccumulation): View
    {
        abort_unless($mantra->is_active, 404);

        $prayerRequest = null;

        if ($request->filled('prayer')) {
            $prayerRequest = PrayerRequest::query()
                ->publiclyVisible()
                ->where('slug', $request->string('prayer'))
                ->first();
        }

        $mantra->loadMissing('customPractice');

        return view('mantras.show', [
            'mantra' => $mantra,
            'prayerRequest' => $prayerRequest,
            'yearlyGoal' => $yearlyAccumulation->forMantra($mantra),
        ]);
    }
}

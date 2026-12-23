<?php

namespace App\Http\Controllers;

use App\MantraSection;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\Services\YearlyMantraAccumulation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MantraController extends Controller
{
    public function index(YearlyMantraAccumulation $yearlyAccumulation): View
    {
        $mantras = Mantra::query()->active()->ordered()->get();

        return view('mantras.index', [
            'sections' => collect(MantraSection::cases())->mapWithKeys(
                fn (MantraSection $section) => [
                    $section->value => $mantras
                        ->where('section', $section)
                        ->where('is_custom_option', false)
                        ->values(),
                ],
            ),
            'customMantra' => $mantras->firstWhere('is_custom_option', true),
            'yearlyGoals' => $yearlyAccumulation->forMantras($mantras),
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

        return view('mantras.show', [
            'mantra' => $mantra,
            'prayerRequest' => $prayerRequest,
            'yearlyGoal' => $yearlyAccumulation->forMantra($mantra),
        ]);
    }
}

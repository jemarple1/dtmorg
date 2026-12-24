<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomPracticeRequest;
use App\MantraSection;
use App\Models\CustomPractice;
use App\Models\CustomPracticeLike;
use App\Models\Mantra;
use App\PracticeCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomPracticeController extends Controller
{
    public function index(Request $request): View
    {
        $likerKey = $this->likerKey($request);

        $practices = CustomPractice::query()
            ->active()
            ->with(['user', 'mantra'])
            ->orderedByLikes()
            ->get();

        $likedIds = CustomPracticeLike::query()
            ->where('liker_key', $likerKey)
            ->whereIn('custom_practice_id', $practices->pluck('id'))
            ->pluck('custom_practice_id');

        $practices->each(function (CustomPractice $practice) use ($likedIds): void {
            $practice->setAttribute('liked_by_visitor', $likedIds->contains($practice->id));
        });

        return view('custom-practices.index', [
            'openPractices' => $practices->where('requires_transmission', false)->values(),
            'transmissionPractices' => $practices->where('requires_transmission', true)->values(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', CustomPractice::class);

        return view('custom-practices.create');
    }

    public function store(StoreCustomPracticeRequest $request): RedirectResponse
    {
        $baseSlug = Str::slug($request->string('title')->toString());
        $slug = $baseSlug !== '' ? $baseSlug : 'custom-practice';
        $suffix = 1;

        while (CustomPractice::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        $requiresTransmission = $request->boolean('requires_transmission');

        $practice = DB::transaction(function () use ($request, $slug, $requiresTransmission): CustomPractice {
            $practice = CustomPractice::query()->create([
                'user_id' => $request->user()->id,
                'title' => $request->string('title')->toString(),
                'slug' => $slug,
                'description' => $request->string('description')->toString(),
                'practice_text' => $request->validated('practice_text'),
                'requires_transmission' => $requiresTransmission,
                'is_active' => true,
            ]);

            $mantraSlugBase = 'practice-'.$practice->slug;
            $mantraSlug = $mantraSlugBase;
            $mantraSuffix = 1;

            while (Mantra::query()->where('slug', $mantraSlug)->exists()) {
                $mantraSlug = $mantraSlugBase.'-'.$mantraSuffix;
                $mantraSuffix++;
            }

            Mantra::query()->create([
                'name' => $practice->title,
                'slug' => $mantraSlug,
                'transliteration' => $practice->practice_text,
                'description' => $practice->description,
                'tradition_notes' => $requiresTransmission
                    ? 'This user-generated practice may require transmission from a qualified teacher.'
                    : 'This user-generated practice was shared by a member of the community.',
                'section' => $requiresTransmission ? MantraSection::Transmission : MantraSection::Open,
                'category' => PracticeCategory::Mantra,
                'is_custom_option' => false,
                'is_website_supplied' => false,
                'custom_practice_id' => $practice->id,
                'is_active' => true,
                'sort_order' => 50,
            ]);

            return $practice;
        });

        return redirect()
            ->route('custom-practices.show', $practice)
            ->with('status', 'Your practice has been added. Others may heart it without signing in.');
    }

    public function show(Request $request, CustomPractice $customPractice): View
    {
        abort_unless($customPractice->is_active || $request->user()?->id === $customPractice->user_id, 404);

        $customPractice->load(['user', 'mantra'])->loadCount('likes');
        $customPractice->setAttribute(
            'liked_by_visitor',
            $customPractice->likes()->where('liker_key', $this->likerKey($request))->exists(),
        );

        return view('custom-practices.show', [
            'practice' => $customPractice,
        ]);
    }

    public function like(Request $request, CustomPractice $customPractice): RedirectResponse
    {
        abort_unless($customPractice->is_active, 404);

        $likerKey = $this->likerKey($request);
        $existing = $customPractice->likes()->where('liker_key', $likerKey)->first();

        if ($existing) {
            $existing->delete();
        } else {
            $customPractice->likes()->create(['liker_key' => $likerKey]);
        }

        return back();
    }

    private function likerKey(Request $request): string
    {
        if ($request->user()) {
            return 'user:'.$request->user()->id;
        }

        $visitor = $request->cookie('practice_visitor') ?: $request->attributes->get('practice_visitor');

        return 'guest:'.$visitor;
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomPracticeRequest;
use App\Models\CustomPractice;
use App\Models\CustomPracticeLike;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomPracticeController extends Controller
{
    public function index(Request $request): View
    {
        $likerKey = $this->likerKey($request);

        $practices = CustomPractice::query()
            ->active()
            ->with('user')
            ->withCount('likes')
            ->latest()
            ->paginate(12);

        $likedIds = CustomPracticeLike::query()
            ->where('liker_key', $likerKey)
            ->whereIn('custom_practice_id', $practices->pluck('id'))
            ->pluck('custom_practice_id');

        $practices->getCollection()->each(function (CustomPractice $practice) use ($likedIds): void {
            $practice->setAttribute('liked_by_visitor', $likedIds->contains($practice->id));
        });

        return view('custom-practices.index', [
            'practices' => $practices,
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

        $practice = CustomPractice::query()->create([
            'user_id' => $request->user()->id,
            'title' => $request->string('title')->toString(),
            'slug' => $slug,
            'description' => $request->string('description')->toString(),
            'practice_text' => $request->input('practice_text'),
            'is_active' => true,
        ]);

        return redirect()
            ->route('custom-practices.show', $practice)
            ->with('status', 'Your practice has been added. Others may heart it without signing in.');
    }

    public function show(Request $request, CustomPractice $customPractice): View
    {
        abort_unless($customPractice->is_active || $request->user()?->id === $customPractice->user_id, 404);

        $customPractice->load('user')->loadCount('likes');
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

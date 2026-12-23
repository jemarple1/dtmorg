<?php

namespace App\Http\Controllers;

use App\Models\SocialPost;
use Illuminate\View\View;

class CommunityUpdateController extends Controller
{
    public function index(): View
    {
        return view('community-updates.index', [
            'posts' => SocialPost::query()
                ->published()
                ->latest('published_at')
                ->paginate(10),
        ]);
    }

    public function show(SocialPost $socialPost): View
    {
        abort_unless($socialPost->isPublished(), 404);

        return view('community-updates.show', [
            'post' => $socialPost,
        ]);
    }
}

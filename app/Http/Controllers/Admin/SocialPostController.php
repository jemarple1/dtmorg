<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSocialPostRequest;
use App\Http\Requests\Admin\UpdateSocialPostRequest;
use App\Models\SocialPost;
use App\Services\AuditLogger;
use App\Services\SocialPublisher;
use App\SocialPostStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class SocialPostController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', SocialPost::class);

        return view('admin.posts.index', [
            'posts' => SocialPost::query()->latest()->paginate(20),
            'queued' => SocialPost::query()->where('status', SocialPostStatus::Queued)->orderBy('queue_position')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', SocialPost::class);

        return view('admin.posts.create');
    }

    public function store(StoreSocialPostRequest $request, SocialPublisher $publisher, AuditLogger $audit): RedirectResponse
    {
        $post = SocialPost::query()->create($this->payload($request));
        $this->applyStatus($post, $request->enum('status', SocialPostStatus::class), $publisher);
        $audit->record('social_post.created', $post);

        return redirect()->route('admin.posts.index')->with('status', 'Post saved.');
    }

    public function edit(SocialPost $post): View
    {
        $this->authorize('update', $post);

        return view('admin.posts.edit', ['post' => $post]);
    }

    public function update(UpdateSocialPostRequest $request, SocialPost $post, SocialPublisher $publisher, AuditLogger $audit): RedirectResponse
    {
        $post->update($this->payload($request, $post));
        $this->applyStatus($post, $request->enum('status', SocialPostStatus::class), $publisher);
        $audit->record('social_post.updated', $post);

        return redirect()->route('admin.posts.index')->with('status', 'Post updated.');
    }

    public function destroy(SocialPost $post, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('delete', $post);
        abort_unless($post->status === SocialPostStatus::Draft, 403);
        $post->delete();
        $audit->record('social_post.deleted', $post);

        return back()->with('status', 'Draft deleted.');
    }

    public function preview(SocialPost $post): View
    {
        $this->authorize('view', $post);

        return view('admin.posts.preview', ['post' => $post]);
    }

    public function reorder(Request $request): RedirectResponse
    {
        $this->authorize('viewAny', SocialPost::class);

        $ids = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:social_posts,id'],
        ])['order'];

        foreach ($ids as $position => $id) {
            SocialPost::query()->whereKey($id)->update(['queue_position' => $position + 1]);
        }

        return back()->with('status', 'Queue order updated.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(StoreSocialPostRequest|UpdateSocialPostRequest $request, ?SocialPost $post = null): array
    {
        $scheduledFor = null;

        if ($request->filled('scheduled_date')) {
            $scheduledFor = Carbon::parse($request->input('scheduled_date').' '.($request->input('scheduled_time') ?: '09:00'));
        }

        $data = [
            'title' => $request->string('title')->toString(),
            'content' => $request->string('content')->toString(),
            'external_url' => $request->input('external_url'),
            'status' => $request->input('status'),
            'is_featured' => $request->boolean('is_featured'),
            'scheduled_for' => $scheduledFor,
        ];

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('posts', 'public');
        } elseif ($post) {
            $data['image_path'] = $post->image_path;
        }

        if ($request->input('status') === SocialPostStatus::Queued->value) {
            $data['queue_position'] = $post?->queue_position ?? ((int) SocialPost::query()->max('queue_position') + 1);
        }

        return $data;
    }

    private function applyStatus(SocialPost $post, SocialPostStatus $status, SocialPublisher $publisher): void
    {
        if ($status === SocialPostStatus::Published) {
            $publisher->publish($post);
        }
    }
}

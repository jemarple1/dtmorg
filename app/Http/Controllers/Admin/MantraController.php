<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMantraRequest;
use App\Http\Requests\Admin\UpdateMantraRequest;
use App\Models\Mantra;
use App\PracticeCategory;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MantraController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Mantra::class);

        return view('admin.mantras.index', [
            'mantras' => Mantra::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Mantra::class);

        return view('admin.mantras.create');
    }

    public function store(StoreMantraRequest $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_custom_option'] = $request->boolean('is_custom_option');
        $data['is_website_supplied'] = true;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['category'] = $data['category'] ?? PracticeCategory::Mantra->value;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('mantras', 'public');
        }

        $mantra = Mantra::query()->create($data);
        $audit->record('mantra.created', $mantra);

        return redirect()->route('admin.mantras.index')->with('status', 'Mantra saved.');
    }

    public function edit(Mantra $mantra): View
    {
        $this->authorize('update', $mantra);

        return view('admin.mantras.edit', ['mantra' => $mantra]);
    }

    public function update(UpdateMantraRequest $request, Mantra $mantra, AuditLogger $audit): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['is_active'] = $request->boolean('is_active');
        $data['is_custom_option'] = $request->boolean('is_custom_option');

        if ($request->hasFile('image')) {
            if ($mantra->image_path) {
                Storage::disk('public')->delete($mantra->image_path);
            }
            $data['image_path'] = $request->file('image')->store('mantras', 'public');
        }

        $mantra->update($data);
        $audit->record('mantra.updated', $mantra);

        return redirect()->route('admin.mantras.index')->with('status', 'Mantra updated.');
    }

    public function destroy(Mantra $mantra, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('delete', $mantra);

        $mantra->update(['is_active' => false]);
        $audit->record('mantra.deactivated', $mantra);

        return back()->with('status', 'Mantra deactivated.');
    }
}

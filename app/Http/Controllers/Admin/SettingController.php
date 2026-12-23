<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Services\AuditLogger;
use App\Services\SettingStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(SettingStore $settings): View
    {
        return view('admin.settings.edit', [
            'settings' => $settings->all(),
        ]);
    }

    public function update(UpdateSettingsRequest $request, SettingStore $settings, AuditLogger $audit): RedirectResponse
    {
        $settings->setMany($request->validated());
        $audit->record('settings.updated');

        return back()->with('status', 'Settings saved.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MeritDedication;
use Illuminate\View\View;

class DedicationController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', MeritDedication::class);

        return view('admin.dedications.index', [
            'dedications' => MeritDedication::query()
                ->with(['mantra', 'prayerRequest'])
                ->latest()
                ->paginate(30),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\CommitmentStatus;
use App\EmailLogStatus;
use App\Http\Controllers\Controller;
use App\Models\Commitment;
use App\Models\EmailLog;
use App\Models\MeritDedication;
use App\Models\PrayerRequest;
use App\PrayerRequestStatus;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'commitments' => Commitment::query()->count(),
                'active' => Commitment::query()->where('status', CommitmentStatus::Active)->count(),
                'completed' => Commitment::query()->where('status', CommitmentStatus::Completed)->count(),
                'accumulated' => (int) Commitment::query()->sum('accumulated_count'),
                'prayers' => PrayerRequest::query()->count(),
                'pending' => PrayerRequest::query()->where('status', PrayerRequestStatus::Pending)->count(),
                'dedications' => MeritDedication::query()->count(),
                'emails_sent' => EmailLog::query()->where('status', EmailLogStatus::Sent)->count(),
                'emails_failed' => EmailLog::query()->where('status', EmailLogStatus::Failed)->count(),
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Actions\SendAdminTestEmailAction;
use App\EmailLogStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SendAdminTestEmailRequest;
use App\Jobs\SendCommitmentReminderJob;
use App\Models\Commitment;
use App\Models\EmailLog;
use App\Services\MailDiagnostics;
use App\Services\SettingStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailController extends Controller
{
    public function index(SettingStore $settings, MailDiagnostics $diagnostics): View
    {
        return view('admin.emails.index', [
            'logs' => EmailLog::query()->latest()->paginate(30),
            'queuedReminders' => Commitment::query()->dueForReminder()->count(),
            'failed' => EmailLog::query()->where('status', EmailLogStatus::Failed)->count(),
            'interval' => $settings->get('prayer_email_interval_hours', 48),
            'reminderIntro' => $settings->get('reminder_intro', ''),
            'diagnostics' => $diagnostics->snapshot(),
        ]);
    }

    public function sendTest(SendAdminTestEmailRequest $request, SendAdminTestEmailAction $send): RedirectResponse
    {
        $result = $send->handle($request->string('recipient')->toString());

        $redirect = back()
            ->with('mail_test_ok', $result['ok'])
            ->with('mail_test_details', $result['details']);

        if ($result['ok']) {
            return $redirect->with('status', $result['message']);
        }

        return $redirect->with('mail_test_message', $result['message']);
    }

    public function retry(EmailLog $emailLog): RedirectResponse
    {
        abort_unless($emailLog->status === EmailLogStatus::Failed, 404);
        abort_unless($emailLog->type === 'reminder' && $emailLog->related_id, 404);

        SendCommitmentReminderJob::dispatch($emailLog->related_id);
        $emailLog->update(['status' => EmailLogStatus::Queued, 'error' => null]);

        return back()->with('status', 'Delivery retry queued.');
    }

    public function update(Request $request, SettingStore $settings): RedirectResponse
    {
        $data = $request->validate([
            'prayer_email_interval_hours' => ['required', 'integer', 'min:12', 'max:336'],
            'reminder_intro' => ['nullable', 'string', 'max:1000'],
        ]);

        $settings->setMany($data);

        return back()->with('status', 'Email settings saved.');
    }
}

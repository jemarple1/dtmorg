<x-admin-layout title="Email">
    <h1 class="text-4xl text-space">Email management</h1>
    <p class="mt-3">Queued reminders waiting: {{ $queuedReminders }}. Failed deliveries: {{ $failed }}.</p>

    <section class="surface mt-6 grid max-w-3xl gap-3 px-5 py-6">
        <h2 class="text-2xl text-space">Mail configuration</h2>
        <p>These values come from the server environment. The mailbox password is never displayed.</p>
        <dl class="grid gap-2 text-sm">
            <div><dt class="text-muted">Mailer</dt><dd>{{ $diagnostics['mailer'] }}</dd></div>
            <div><dt class="text-muted">SMTP host</dt><dd>{{ $diagnostics['host'] ?: 'Not set' }}</dd></div>
            <div><dt class="text-muted">SMTP port</dt><dd>{{ $diagnostics['port'] ?: 'Not set' }}</dd></div>
            <div><dt class="text-muted">SMTP scheme</dt><dd>{{ $diagnostics['scheme'] ?: 'Automatic' }}</dd></div>
            <div><dt class="text-muted">SMTP username</dt><dd>{{ $diagnostics['username'] ?: 'Not set' }}</dd></div>
            <div><dt class="text-muted">SMTP password</dt><dd>{{ $diagnostics['password_configured'] ? 'Configured' : 'Missing' }}</dd></div>
            <div><dt class="text-muted">From address</dt><dd>{{ $diagnostics['from_address'] ?: 'Not set' }}</dd></div>
            <div><dt class="text-muted">Queue</dt><dd>{{ $diagnostics['queue'] }} · {{ $diagnostics['pending_jobs'] }} pending · {{ $diagnostics['failed_jobs'] }} failed</dd></div>
        </dl>
        @if ($diagnostics['notes'] !== [])
            <div class="border border-fire bg-white px-3 py-2">
                <p class="font-medium">Notes</p>
                <ul class="plain-list mt-2">
                    @foreach ($diagnostics['notes'] as $note)
                        <li>{{ $note }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    <form method="POST" action="{{ route('admin.emails.test') }}" class="surface mt-6 grid max-w-2xl gap-4 px-5 py-6">
        @csrf
        <h2 class="text-2xl text-space">Send a test email</h2>
        <p>This sends immediately and reports the mail server response. It does not wait for the queue.</p>
        @if ($errors->any())
            <div class="border border-fire bg-white px-3 py-2 text-fire">
                <ul class="plain-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session()->has('mail_test_ok') && ! session('mail_test_ok'))
            <div class="border border-fire bg-white px-3 py-2">
                <p class="font-medium text-fire">{{ session('mail_test_message', 'The test email could not be sent.') }}</p>
                @if (filled(session('mail_test_details')))
                    <pre class="mt-3 overflow-x-auto whitespace-pre-wrap text-sm">{{ session('mail_test_details') }}</pre>
                @endif
            </div>
        @endif
        <label class="label">Recipient
            <input class="field mt-1" type="email" name="recipient" value="{{ old('recipient', auth()->user()?->email) }}" required>
        </label>
        <button class="btn-primary">Send test email</button>
    </form>

    <form method="POST" action="{{ route('admin.emails.update') }}" class="surface mt-6 grid max-w-2xl gap-4 px-5 py-6">
        @csrf
        @method('PUT')
        <label class="label">Prayer request email interval (hours)
            <input class="field mt-1" type="number" name="prayer_email_interval_hours" value="{{ $interval }}">
        </label>
        <label class="label">Reminder introduction
            <textarea class="field mt-1" name="reminder_intro">{{ $reminderIntro }}</textarea>
        </label>
        <button class="btn-primary">Save email settings</button>
    </form>
    <div class="mt-8 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead><tr class="border-b"><th class="py-2">Type</th><th>Subject</th><th>Status</th><th>Error notes</th><th></th></tr></thead>
            <tbody>
            @foreach ($logs as $log)
                <tr class="border-b border-[#e4dccf] align-top">
                    <td class="py-3">{{ $log->type }}</td>
                    <td>{{ $log->subject }}</td>
                    <td>{{ $log->status->value }}</td>
                    <td>
                        @if (filled($log->error))
                            <pre class="max-w-xl overflow-x-auto whitespace-pre-wrap text-xs">{{ $log->error }}</pre>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if ($log->status === \App\EmailLogStatus::Failed && $log->type === 'reminder')
                            <form method="POST" action="{{ route('admin.emails.retry', $log) }}">@csrf<button>Retry</button></form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $logs->links() }}</div>
</x-admin-layout>

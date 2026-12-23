<x-admin-layout title="Email">
    <h1 class="text-4xl text-space">Email management</h1>
    <p class="mt-3">Queued reminders waiting: {{ $queuedReminders }}. Failed deliveries: {{ $failed }}.</p>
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
            <thead><tr class="border-b"><th class="py-2">Type</th><th>Subject</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($logs as $log)
                <tr class="border-b border-[#e4dccf]">
                    <td class="py-3">{{ $log->type }}</td>
                    <td>{{ $log->subject }}</td>
                    <td>{{ $log->status->value }}</td>
                    <td>
                        @if ($log->status === \App\EmailLogStatus::Failed)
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

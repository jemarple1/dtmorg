@if ($token)
    <nav class="mt-6 flex flex-wrap gap-4 text-sm">
        <a href="{{ route('commitments.manage', $token) }}">Dashboard</a>
        <a href="{{ route('commitments.progress', $token) }}">Progress</a>
        <a href="{{ route('commitments.preferences', $token) }}">Reminders</a>
        <a href="{{ route('commitments.history', $token) }}">History</a>
    </nav>
@endif

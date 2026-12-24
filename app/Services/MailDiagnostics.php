<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class MailDiagnostics
{
    /**
     * @return array{
     *     mailer: string,
     *     host: string|null,
     *     port: int|string|null,
     *     scheme: string|null,
     *     username: string|null,
     *     password_configured: bool,
     *     from_address: string|null,
     *     from_name: string|null,
     *     ehlo_domain: string|null,
     *     queue: string,
     *     pending_jobs: int,
     *     failed_jobs: int,
     *     notes: list<string>
     * }
     */
    public function snapshot(): array
    {
        $mailer = (string) config('mail.default');
        $smtp = config('mail.mailers.smtp', []);
        $passwordConfigured = filled($smtp['password'] ?? null);
        $queue = (string) config('queue.default');
        $pendingJobs = Schema::hasTable('jobs') ? (int) DB::table('jobs')->count() : 0;
        $failedJobs = Schema::hasTable('failed_jobs') ? (int) DB::table('failed_jobs')->count() : 0;

        $notes = [];

        if (in_array($mailer, ['log', 'array'], true)) {
            $notes[] = 'The mailer is set to '.$mailer.', so Laravel records messages without delivering them through SMTP.';
        }

        if ($mailer === 'smtp' && blank($smtp['host'] ?? null)) {
            $notes[] = 'SMTP is selected, but MAIL_HOST is empty.';
        }

        if ($mailer === 'smtp' && blank($smtp['username'] ?? null)) {
            $notes[] = 'SMTP is selected, but MAIL_USERNAME is empty.';
        }

        if ($mailer === 'smtp' && ! $passwordConfigured) {
            $notes[] = 'SMTP is selected, but MAIL_PASSWORD is empty. Gandi will reject the login until the mailbox password is set.';
        }

        if (blank(config('mail.from.address')) || config('mail.from.address') === 'hello@example.com') {
            $notes[] = 'MAIL_FROM_ADDRESS is missing or still set to the Laravel placeholder.';
        }

        if ($queue !== 'sync' && $pendingJobs > 0) {
            $notes[] = 'There are '.$pendingJobs.' queued job(s). Commitment confirmations and contact messages stay unsent until a queue worker processes them.';
        }

        if ($failedJobs > 0) {
            $notes[] = 'There are '.$failedJobs.' failed queue job(s). Open the failed job error for the delivery exception.';
        }

        $notes[] = 'Daily reminders, prayer-request notices, and dedication reports also need the scheduler to run.';

        return [
            'mailer' => $mailer,
            'host' => $smtp['host'] ?? null,
            'port' => $smtp['port'] ?? null,
            'scheme' => $smtp['scheme'] ?? null,
            'username' => $smtp['username'] ?? null,
            'password_configured' => $passwordConfigured,
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
            'ehlo_domain' => $smtp['local_domain'] ?? null,
            'queue' => $queue,
            'pending_jobs' => $pendingJobs,
            'failed_jobs' => $failedJobs,
            'notes' => $notes,
        ];
    }

    public function describe(Throwable $exception): string
    {
        $lines = [];
        $current = $exception;
        $depth = 0;

        while ($current instanceof Throwable) {
            $prefix = $depth === 0 ? 'Exception' : 'Caused by';
            $lines[] = $prefix.': '.$current::class;
            $lines[] = 'Message: '.$current->getMessage();
            $lines[] = 'Location: '.$current->getFile().':'.$current->getLine();
            $current = $current->getPrevious();
            $depth++;
        }

        $snapshot = $this->snapshot();
        $lines[] = 'Mailer: '.$snapshot['mailer'];
        $lines[] = 'SMTP host: '.($snapshot['host'] ?: '(empty)');
        $lines[] = 'SMTP port: '.($snapshot['port'] ?: '(empty)');
        $lines[] = 'SMTP scheme: '.($snapshot['scheme'] ?: '(automatic)');
        $lines[] = 'SMTP username: '.($snapshot['username'] ?: '(empty)');
        $lines[] = 'SMTP password configured: '.($snapshot['password_configured'] ? 'yes' : 'no');
        $lines[] = 'From: '.($snapshot['from_address'] ?: '(empty)');
        $lines[] = 'Queue: '.$snapshot['queue'];

        foreach ($snapshot['notes'] as $note) {
            $lines[] = 'Note: '.$note;
        }

        return implode("\n", $lines);
    }
}

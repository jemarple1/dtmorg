<?php

namespace App\Actions;

use App\EmailLogStatus;
use App\Mail\AdminTestMail;
use App\Models\EmailLog;
use App\Services\CommitmentTokenService;
use App\Services\MailDiagnostics;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendAdminTestEmailAction
{
    public function __construct(private MailDiagnostics $diagnostics) {}

    /**
     * @return array{ok: bool, message: string, details: string|null}
     */
    public function handle(string $recipient): array
    {
        $recipient = strtolower(trim($recipient));
        $subject = 'Dedicate the Merit test email';

        $log = EmailLog::query()->create([
            'type' => 'admin_test',
            'recipient_hash' => CommitmentTokenService::hashEmail($recipient),
            'subject' => $subject,
            'status' => EmailLogStatus::Queued,
        ]);

        try {
            Mail::to($recipient)->send(new AdminTestMail($recipient, now()->toDayDateTimeString()));

            $log->update([
                'status' => EmailLogStatus::Sent,
                'sent_at' => now(),
                'error' => null,
            ]);

            $mailer = (string) config('mail.default');
            $message = in_array($mailer, ['log', 'array'], true)
                ? 'The test message was accepted by the '.$mailer.' mailer. That mailer does not deliver mail through SMTP.'
                : 'The test email was accepted for delivery to '.$recipient.'. Check that inbox, including spam.';

            return [
                'ok' => true,
                'message' => $message,
                'details' => null,
            ];
        } catch (Throwable $exception) {
            $details = $this->diagnostics->describe($exception);

            $log->update([
                'status' => EmailLogStatus::Failed,
                'error' => $details,
            ]);

            Log::error('Admin test email failed.', [
                'recipient_hash' => $log->recipient_hash,
                'details' => $details,
            ]);

            return [
                'ok' => false,
                'message' => 'The test email could not be sent.',
                'details' => $details,
            ];
        }
    }
}

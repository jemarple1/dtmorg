<?php

namespace Tests\Feature;

use App\EmailLogStatus;
use App\Mail\AdminTestMail;
use App\Models\EmailLog;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class AdminEmailTest extends TestCase
{
    public function test_guests_are_redirected_from_email_management(): void
    {
        $this->get(route('admin.emails.index'))->assertRedirect(route('login'));
    }

    public function test_members_cannot_open_email_management(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->get(route('admin.emails.index'))
            ->assertForbidden();
    }

    public function test_admin_email_page_shows_mail_diagnostics_and_the_test_form(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.emails.index'))
            ->assertOk()
            ->assertSee('Mail configuration')
            ->assertSee('Send a test email')
            ->assertSee('SMTP password')
            ->assertDontSee('Prayer request email interval')
            ->assertDontSee('MAIL_PASSWORD=');
    }

    public function test_admin_can_send_a_test_email(): void
    {
        Mail::fake();

        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.emails.index'))
            ->post(route('admin.emails.test'), [
                'recipient' => 'admin@example.com',
            ])
            ->assertRedirect(route('admin.emails.index'))
            ->assertSessionHas('mail_test_ok', true);

        Mail::assertSent(AdminTestMail::class, function (AdminTestMail $mail): bool {
            return $mail->hasTo('admin@example.com');
        });

        $this->assertDatabaseHas('email_logs', [
            'type' => 'admin_test',
            'subject' => 'Dedicate the Merit test email',
            'status' => EmailLogStatus::Sent->value,
        ]);
    }

    public function test_test_email_requires_a_valid_recipient(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.emails.index'))
            ->post(route('admin.emails.test'), [
                'recipient' => 'not-an-email',
            ])
            ->assertRedirect(route('admin.emails.index'))
            ->assertSessionHasErrors([
                'recipient' => 'Please enter a valid email address for the test message.',
            ]);

        $this->assertDatabaseMissing('email_logs', [
            'type' => 'admin_test',
        ]);
    }

    public function test_failed_test_email_shows_detailed_error_notes(): void
    {
        $admin = User::factory()->admin()->create();

        Mail::shouldReceive('to')
            ->once()
            ->with('admin@example.com')
            ->andReturnSelf();
        Mail::shouldReceive('send')
            ->once()
            ->andThrow(new TransportException('Failed to authenticate on SMTP server with username "chokyi@dedicatethemerit.org".'));

        $this->actingAs($admin)
            ->from(route('admin.emails.index'))
            ->post(route('admin.emails.test'), [
                'recipient' => 'admin@example.com',
            ])
            ->assertRedirect(route('admin.emails.index'))
            ->assertSessionHas('mail_test_ok', false)
            ->assertSessionHas('mail_test_message', 'The test email could not be sent.')
            ->assertSessionHas('mail_test_details');

        $details = session('mail_test_details');

        $this->assertIsString($details);
        $this->assertStringContainsString('Failed to authenticate on SMTP server', $details);
        $this->assertStringContainsString('SMTP password configured:', $details);

        $log = EmailLog::query()->where('type', 'admin_test')->first();

        $this->assertNotNull($log);
        $this->assertSame(EmailLogStatus::Failed, $log->status);
        $this->assertNotNull($log->error);
        $this->assertStringContainsString('Failed to authenticate on SMTP server', $log->error);
    }

    public function test_members_cannot_send_a_test_email(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->post(route('admin.emails.test'), [
                'recipient' => 'member@example.com',
            ])
            ->assertForbidden();
    }
}

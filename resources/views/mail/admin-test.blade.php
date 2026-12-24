<x-mail::message>
# Test email

This message was sent from the Dedicate the Merit admin portal to confirm that outgoing mail is working.

**Recipient:** {{ $recipient }}
**Sent at:** {{ $sentAt }}
**Mailer:** {{ config('mail.default') }}

If you received this, SMTP delivery from the website succeeded.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>

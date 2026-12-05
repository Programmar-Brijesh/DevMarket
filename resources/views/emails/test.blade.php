@component('mail::message')
# SMTP Connection Verification Successful!

This is an automated test email sent from your **ProjectHub SuperAdmin Control Center**.

- **Status:** SMTP Connected & Authenticated
- **Timestamp:** {{ $testTime }}
- **Mailer:** {{ config('mail.default') }}

If you received this message, your custom email server credentials are functioning properly!

Thanks,<br>
**{{ config('app.name') }} SuperAdmin System**
@endcomponent

@component('mail::message')
# Security Alert: Password Updated

Hi **{{ $user->name }}**,

This is an automated notification to confirm that your **ProjectHub account password** was changed successfully.

- **Timestamp:** {{ $changeTime }}
- **IP Address:** `{{ $ipAddress ?? '127.0.0.1' }}`

If you initiated this change, no further action is required. If you did **NOT** request this password change, please secure your account immediately or contact support.

@component('mail::button', ['url' => route('profile.security')])
View Security Dashboard
@endcomponent

Security Team,<br>
**{{ config('app.name') }}**
@endcomponent

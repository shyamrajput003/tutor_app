@component('mail::message')
# Account Approved!

Hello {{ $teacher->name }},

Congratulations! Your teacher account has been approved by the administrator.

You can now login to your account and start creating test series.

@component('mail::button', ['url' => $loginUrl])
Login to Account
@endcomponent

**Account Details:**
- **Email:** {{ $teacher->email }}
- **Name:** {{ $teacher->name }}
- **Specialization:** {{ $teacher->specialization }}

If you have any questions, please contact our support team.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
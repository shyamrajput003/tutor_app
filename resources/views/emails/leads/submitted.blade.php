@component('mail::message')
# New website lead

A visitor submitted the lead form on **{{ config('app.name') }}**.

**Name:** {{ $lead->name }}  
**Email:** {{ $lead->email }}  
**Phone:** {{ $lead->phone }}  
**Role:** {{ $lead->user_type }}

@if($lead->city)
**City:** {{ $lead->city }}
@endif
@if($lead->subject)
**Subject:** {{ $lead->subject }}
@endif
@if($lead->message)
**Message:**  
{{ $lead->message }}
@endif

**Submitted at:** {{ $lead->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}

Thanks,<br>
{{ config('app.name') }} (automated)
@endcomponent

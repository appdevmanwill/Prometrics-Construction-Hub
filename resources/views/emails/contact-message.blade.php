<x-mail::message>
# New {{ $type }}

Prometrics Construction Hub received a new website submission.

**Name:** {{ $inquiry->name }}  
**Email:** {{ $inquiry->email }}  
**Phone:** {{ $inquiry->phone ?: 'Not provided' }}  
**Subject:** {{ $inquiry->subject ?: $type }}

<x-mail::panel>
{!! nl2br(e($inquiry->message)) !!}
</x-mail::panel>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>

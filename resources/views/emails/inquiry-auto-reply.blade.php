<x-mail::message>
# Thank you, {{ $inquiry->name }}

We received your {{ strtolower($type) }} and our team will review it shortly.

**Reference:** #{{ $inquiry->id }}  
**Subject:** {{ $inquiry->subject ?: $type }}

<x-mail::panel>
{!! nl2br(e($inquiry->message)) !!}
</x-mail::panel>

Prometrics Construction Hub<br>
{{ config('app.name') }}
</x-mail::message>

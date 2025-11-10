<x-mail::message>
# Hello {{ $recipientName }},

{{ $replyBody }}

---
Original message:

> {{ $originalMessage }}

Thanks,
<br>
{{ config('app.name') }} Support Team
</x-mail::message>

@component('mail::message')
{!! $content !!}

---

This is a message from the {{ config('app.name') }} administration team.

Thanks,<br>
{{ config('app.name') }}
@endcomponent

<x-mail::message>
# {{ $alertSubject }}

{{ $intro }}

{{ $body }}

@if($ctaUrl)
<x-mail::button :url="$ctaUrl">
{{ $ctaLabel ?: 'View update' }}
</x-mail::button>
@endif

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>

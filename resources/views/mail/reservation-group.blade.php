@php use Carbon\Carbon; @endphp

<x-mail::message>
# {{ __("mail.group_reservation_{$action}") }}

{!! __("mail.group_reservation_{$action}_message", [
'group' => '<strong>' . e($reservation->reserver_name) . '</strong>'
]) !!}

<x-mail::panel>
**{{ __('mail.reservation_details') }}**

- **{{ __('mail.sport_field') }}:** {{ $reservation->sportField->name }}
- **{{ __('mail.date') }}:** {{ Carbon::parse($reservation->start_time)->format('j.n.Y') }}
- **{{ __('mail.start_time') }}:** {{ Carbon::parse($reservation->start_time)->format('H:i') }}
- **{{ __('mail.end_time') }}:** {{ Carbon::parse($reservation->end_time)->format('H:i') }}
</x-mail::panel>

@if($action !== 'deleted' && $manageUrl)
<x-mail::button :url="$manageUrl">
{{ __('mail.manage_reservation') }}
</x-mail::button>
@endif

{{ __('mail.thanks') }},
{{ config('app.name') }}
</x-mail::message>

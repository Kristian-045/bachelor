<x-mail::message>
# {{ __('mail.reservation_confirmed') }}

{{ __('mail.hello', ['name' => $reservation->reserver->name]) }}

{{ __('mail.reservation_created_message') }}

<x-mail::panel>
**{{ __('mail.reservation_details') }}**

- **{{ __('mail.id') }}:** #{{ $reservation->id }}
  </x-mail::panel>

<x-mail::button
{{--    todo  update to something better--}}
    :url="route('sport-field.view', $reservation->sport_field_id)"
>
{{ __('mail.view_reservation') }}
</x-mail::button>

{{ __('mail.thanks') }},<br>
{{ config('app.name') }}
</x-mail::message>

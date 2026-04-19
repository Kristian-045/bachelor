<x-mail::message>
# {{ __('mail.verify_guest_reservation_title') }}

{{ __('mail.hello', ['name' => $reservation->reserver_name]) }}

{{ __('mail.verify_guest_reservation_message') }}

<x-mail::panel>
**{{ __('Sport field') }}:** {{ $reservation->sportField->name }}<br>
**{{ __('Date') }}:** {{ $reservation->start_time->format('d.m.Y') }}<br>
**{{ __('Time') }}:** {{ $reservation->start_time->format('H:i') }} - {{ $reservation->end_time->format('H:i') }}
</x-mail::panel>

{{ __('mail.verify_guest_reservation_expiry_notice', ['count' => config('reservation.guest_verification_timeout')]) }}

<x-mail::button :url="$verifyUrl">
{{ __('mail.accept_reservation') }}
</x-mail::button>

{{ __('mail.thanks') }},<br>
{{ config('app.name') }}
</x-mail::message>

@php use Carbon\Carbon; @endphp
<x-mail::message>
# {{ __("mail.group_member_{$action}") }}

{{ __('mail.hello', ['name' => $user?->name ?? __('mail.no_name')]) }}

{{ __("mail.group_member_{$action}_message") }}

<x-mail::panel>
**{{ __('mail.group_details') }}**

- **{{ __('mail.group') }}:** {{ $group->name }}
- **{{ __('mail.role') }}:** {{ $role ?? __('mail.no_role') }}
</x-mail::panel>

<x-mail::button :url="route('group.view',$group)">
{{ __('mail.view_group') }}
</x-mail::button>

{{ __('mail.thanks') }},
{{ config('app.name') }}
</x-mail::message>

@props(['title' => null, 'showFooter' => true])
@php use App\Models\Group;use App\Models\Guest;use App\Models\Reservation;use App\Models\ReservationTemplate;use App\Models\Setting;use App\Models\SportField;use App\Models\User; @endphp
    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-white dark:bg-zinc-800 flex flex-col">

@php
    $links = [
        ['route'=>route('group.view-all'),'name'=>__('Groups')],
        ['route'=>route('sport-field.view-all'),'name'=>__('Sport fields')],
    ];
    if (auth()->user()!== null){
        array_unshift($links, [
          'route'=>route('reservation.my-reservation'),'name'=>__('My reservations')
        ]);
    }

    $permissions = [
        'canManageReservations' => auth()->user()?->can('manageAny', Reservation::class),
        'canManageReservationTemplates' => auth()->user()?->can('manageAny', ReservationTemplate::class),
        'canManageUsers' => auth()->user()?->can('manageAny', User::class),
        'canManageGroups' => auth()->user()?->can('manageAny', Group::class),
        'canManageGuests' => auth()->user()?->can('manageAny', Guest::class),
        'canManageSportFields' => auth()->user()?->can('manageAny', SportField::class),
        'canManageSettings' => auth()->user()?->can('view-any', Setting::class),
    ];

@endphp

<flux:navbar class="box-padding justify-between block! sm:flex! sticky top-0 bg-white dark:bg-zinc-800 z-10
shadow-sm dark:shadow-md/20 dark:border-b border-b-zinc-600 py-auto h-[64px]"
             x-data="{ open: false }">
    {{-- Mobile Header --}}
    <div class="sm:hidden flex justify-between w-full relative z-10 bg-white dark:bg-zinc-800 ">
        <a href="{{ route('home') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse">
            <x-app-logo/>
        </a>
        <div class="flex gap-1">
            <flux:button x-data x-on:click="$flux.dark = ! $flux.dark"
                         icon="moon"
                         variant="subtle"
                         aria-label="Toggle dark mode"/>
            <button
                @click="open = !open"
                class="ml-2 lg:hidden flex items-center justify-center w-10 h-10 rounded-md border
            border-zinc-300 dark:border-zinc-600 cursor-pointer"
            >
                <flux:icon name="bars-2"/>
            </button>
        </div>
    </div>

    {{-- Desktop Links --}}
    <div class="hidden sm:flex">
        <a href="{{ route('home') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
            <x-app-logo/>
        </a>
        @foreach($links as $link)
            <flux:navbar.item href="{{$link['route']}}" wire:navigate>{{$link['name']}}</flux:navbar.item>
        @endforeach

        @include('components.layouts.app.partials.manage-dropdown', $permissions)
    </div>

    {{-- Desktop User Menu --}}
    <div class="hidden sm:flex items-center">
        <flux:button x-data x-on:click="$flux.dark = ! $flux.dark"
                     icon="moon"
                     variant="subtle"
                     aria-label="Toggle dark mode"/>

        @include('components.layouts.app.partials.user-dropdown')
    </div>

    {{-- Mobile Menu --}}
    @include('components.layouts.app.partials.mobile-menu', array_merge($permissions, ['links' => $links]))

</flux:navbar>

<main class="flex-grow">
    {{ $slot }}
</main>

@if($showFooter)
    @include('partials.footer', ['links' => $links])
@endif

@persist('toast')
<flux:toast.group>
    <flux:toast/>
</flux:toast.group>
@endpersist

@fluxScripts
@if (session()->has('toast-success'))
    <div x-data x-init="$flux.toast({ text: '{{ addslashes((string) session('toast-success')) }}', variant: 'success' })"></div>
@endif
@if (session()->has('toast-error'))
    <div x-data x-init="$flux.toast({ text: '{{ addslashes((string) session('toast-error')) }}', variant: 'danger' })"></div>
@endif
@if (session()->has('toast-warning'))
    <div x-data x-init="$flux.toast({ text: '{{ addslashes((string) session('toast-warning')) }}', variant: 'warning' })"></div>
@endif
</body>
</html>

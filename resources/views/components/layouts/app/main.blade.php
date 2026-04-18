@php use App\Models\Setting; @endphp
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

@endphp

<flux:navbar class="box-padding justify-between block! sm:flex! sticky top-0 bg-white dark:bg-zinc-800 z-10
shadow-sm dark:shadow-md/20 dark:border-b border-b-zinc-600 py-auto h-[64px]"
             x-data="{ open: false }">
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
    {{--    links desktop--}}
    <div class="hidden sm:flex">
        <a href="{{ route('home') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
            <x-app-logo/>
        </a>
        @foreach($links as $link)
            <flux:navbar.item href="{{$link['route']}}" wire:navigate>{{$link['name']}}</flux:navbar.item>
        @endforeach

        @php
            $canManageReservations = auth()->user()?->can('manageAny', \App\Models\Reservation::class);
            $canManageReservationTemplates = auth()->user()?->can('manageAny', \App\Models\ReservationTemplate::class);
            $canManageUsers = auth()->user()?->can('manageAny', \App\Models\User::class);
            $canManageGroups = auth()->user()?->can('manageAny', \App\Models\Group::class);
            $canManageGuests = auth()->user()?->can('manageAny', \App\Models\Guest::class);
            $canManageSportFields = auth()->user()?->can('manageAny', \App\Models\SportField::class);
            $canManageSettings = auth()->user()?->can('view-any', \App\Models\Setting::class);
        @endphp

        @if($canManageReservations || $canManageReservationTemplates || $canManageUsers || $canManageGroups || $canManageGuests || $canManageSportFields || $canManageSettings)
            <flux:dropdown>
                <flux:navbar.item icon-trailing="chevron-down">{{ __('Manage') }}</flux:navbar.item>
                <flux:navmenu>
                    @if($canManageReservations)
                        <flux:navmenu.item :href="route('reservation.manage')" icon="calendar-days" icon:variant="outline" wire:navigate>{{ __('Reservations') }}</flux:navmenu.item>
                    @endif
                    @if($canManageReservationTemplates)
                        <flux:navmenu.item :href="route('reservation-template.manage')" icon="arrow-path" icon:variant="outline" wire:navigate>{{ __('Reservation templates') }}</flux:navmenu.item>
                    @endif

                    @if($canManageUsers || $canManageGroups || $canManageGuests)
                        @if($canManageReservations || $canManageReservationTemplates)
                            <flux:menu.separator />
                        @endif
                        @if($canManageUsers)
                            <flux:navmenu.item :href="route('user.manage')" icon="users" icon:variant="outline" wire:navigate>{{ __('Users') }}</flux:navmenu.item>
                        @endif
                        @if($canManageGroups)
                            <flux:navmenu.item :href="route('group.manage')" icon="user-group" icon:variant="outline" wire:navigate>{{ __('Groups') }}</flux:navmenu.item>
                        @endif
                        @if($canManageGuests)
                            <flux:navmenu.item :href="route('guest.manage')" icon="user-plus" icon:variant="outline" wire:navigate>{{ __('Guests') }}</flux:navmenu.item>
                        @endif
                    @endif

                    @if($canManageSportFields)
                        @if($canManageUsers || $canManageGroups || $canManageGuests || $canManageReservations || $canManageReservationTemplates)
                            <flux:menu.separator />
                        @endif
                        <flux:navmenu.item :href="route('sport-field.manage')" icon="map-pin" icon:variant="outline" wire:navigate>{{ __('Sport fields') }}</flux:navmenu.item>
                    @endif

                    @if($canManageSettings)
                        @if($canManageSportFields || $canManageUsers || $canManageGroups || $canManageGuests || $canManageReservations || $canManageReservationTemplates)
                            <flux:menu.separator />
                        @endif
                        <flux:navmenu.item :href="route('setting.view-all')" icon="cog-6-tooth" icon:variant="outline" wire:navigate>{{ __('System settings') }}</flux:navmenu.item>
                    @endif
                </flux:navmenu>
            </flux:dropdown>
        @endif
    </div>
    {{--    user desktop--}}
    <div class="hidden sm:flex items-center">
        <flux:button x-data x-on:click="$flux.dark = ! $flux.dark"
                     icon="moon"
                     variant="subtle"
                     aria-label="Toggle dark mode"/>
        @if(auth()->user())
            <flux:dropdown position="top" align="end">
                <flux:profile
                    class="cursor-pointer"
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />
                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator/>

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('user.view',auth()->id())" icon="user"
                                        icon:variant="outline">
                            {{ __('My profile') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator/>

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                                        icon:variant="outline"
                                        class="w-full cursor-pointer"
                                        data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        @else
            <flux:navbar.item href="{{route('login')}}">{{__('Login')}}</flux:navbar.item>
            <flux:navbar.item href="{{route('register')}}">{{__('Register')}}</flux:navbar.item>
        @endif
    </div>

    {{--    links mobile--}}
    <div
        class="sm:hidden absolute top-full bg-white dark:bg-zinc-800 z-5 w-full left-0
        border-b dark:border-b-zinc-600 border-b-zinc-200 max-h-[calc(100vh-64px)] overflow-y-auto"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-10"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-10">
        <flux:navlist class="p-2">
            @foreach($links as $link)
                <flux:navlist.item href="{{$link['route']}}" wire:navigate>{{$link['name']}}</flux:navlist.item>
            @endforeach

            @php
                $canManageReservations = auth()->user()?->can('manageAny', \App\Models\Reservation::class);
                $canManageReservationTemplates = auth()->user()?->can('manageAny', \App\Models\ReservationTemplate::class);
                $canManageUsers = auth()->user()?->can('manageAny', \App\Models\User::class);
                $canManageGroups = auth()->user()?->can('manageAny', \App\Models\Group::class);
                $canManageGuests = auth()->user()?->can('manageAny', \App\Models\Guest::class);
                $canManageSportFields = auth()->user()?->can('manageAny', \App\Models\SportField::class);
                $canManageSettings = auth()->user()?->can('view-any', \App\Models\Setting::class);
            @endphp

            @if($canManageReservations || $canManageReservationTemplates || $canManageUsers || $canManageGroups || $canManageGuests || $canManageSportFields || $canManageSettings)
                <flux:navlist.group :heading="__('Manage')" expandable>
                    @if($canManageReservations)
                        <flux:navlist.item :href="route('reservation.manage')" icon="calendar-days" icon:variant="outline" wire:navigate>{{ __('Reservations') }}</flux:navlist.item>
                    @endif
                    @if($canManageReservationTemplates)
                        <flux:navlist.item :href="route('reservation-template.manage')" icon="arrow-path" icon:variant="outline" wire:navigate>{{ __('Reservation templates') }}</flux:navlist.item>
                    @endif

                    @if($canManageUsers || $canManageGroups || $canManageGuests)
                        @if($canManageReservations || $canManageReservationTemplates)
                            <flux:separator class="my-2"></flux:separator>
                        @endif
                        @if($canManageUsers)
                            <flux:navlist.item :href="route('user.manage')" icon="users" icon:variant="outline" wire:navigate>{{ __('Users') }}</flux:navlist.item>
                        @endif
                        @if($canManageGroups)
                            <flux:navlist.item :href="route('group.manage')" icon="user-group" icon:variant="outline" wire:navigate>{{ __('Groups') }}</flux:navlist.item>
                        @endif
                        @if($canManageGuests)
                            <flux:navlist.item :href="route('guest.manage')" icon="user-plus" icon:variant="outline" wire:navigate>{{ __('Guests') }}</flux:navlist.item>
                        @endif
                    @endif

                    @if($canManageSportFields)
                        @if($canManageUsers || $canManageGroups || $canManageGuests || $canManageReservations || $canManageReservationTemplates)
                            <flux:separator class="my-2"></flux:separator>
                        @endif
                        <flux:navlist.item :href="route('sport-field.manage')" icon="map-pin" icon:variant="outline" wire:navigate>{{ __('Sport fields') }}</flux:navlist.item>
                    @endif

                    @if($canManageSettings)
                        @if($canManageSportFields || $canManageUsers || $canManageGroups || $canManageGuests || $canManageReservations || $canManageReservationTemplates)
                            <flux:separator class="my-2"></flux:separator>
                        @endif
                        <flux:navlist.item :href="route('setting.view-all')" icon="cog-6-tooth" icon:variant="outline" wire:navigate>{{ __('System settings') }}</flux:navlist.item>
                    @endif
                </flux:navlist.group>
            @endif

            <flux:separator class="my-2"></flux:separator>

            @if(auth()->user())
                <flux:navlist.item>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 py-1.5 text-start text-sm">
                                    <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                        <span class="flex h-full w-full items-center justify-center rounded-lg
                                        bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                            {{ auth()->user()->initials() }}
                                        </span>
                                    </span>

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:navlist.item>

                <flux:navlist.item :href="route('user.view', auth()->id())" icon="user" icon:variant="outline" wire:navigate>
                    {{ __('My profile') }}
                </flux:navlist.item>

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:navlist.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                                       icon:variant="outline"
                                       class="w-full cursor-pointer" data-test="logout-button">
                        {{ __('Log Out') }}
                    </flux:navlist.item>
                </form>
            @else
                <flux:navlist.item href="{{route('login')}}" wire:navigate>{{__('Login')}}</flux:navlist.item>
                <flux:navlist.item href="{{route('register')}}" wire:navigate>{{__('Register')}}</flux:navlist.item>
            @endif
        </flux:navlist>
    </div>

</flux:navbar>

{{ $slot }}

<x-mary-toast position="toast-bottom toast-end" class="fixed z-[9999]"/>
@fluxScripts
</body>
</html>

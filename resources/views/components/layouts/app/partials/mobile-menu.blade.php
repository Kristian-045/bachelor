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

                        <div class="grid flex-1 text-start text-sm leading-tight min-w-0">
                            <div class="flex items-center gap-1 overflow-hidden">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                @if(!auth()->user()->hasVerifiedEmail())
                                    <x-mary-badge class="badge-warning badge-soft badge-xs shrink-0" :value="__('Not verified')"/>
                                @endif
                            </div>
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

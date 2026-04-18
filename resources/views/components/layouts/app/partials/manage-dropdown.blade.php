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

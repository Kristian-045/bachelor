@if(auth()->user())
    <flux:dropdown position="top" align="end">
        <flux:profile
            data-test="user-profile-button"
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

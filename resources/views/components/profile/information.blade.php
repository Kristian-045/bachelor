<div class="mt-3 space-y-2">
    @if($name ?? false)
        <div>
            <flux:heading size="sm" class="text-gray-500">
                {{ __('Name') }}
            </flux:heading>
            <p class="text-base font-medium">
                {{ $name }}
            </p>
        </div>
    @endif

    @if($email ?? false)
        <div>
            <flux:heading size="sm" class="text-gray-500">
                {{ __('Email') }}
            </flux:heading>
            <p class="text-base font-medium break-all">
                {{ $email }}
            </p>
        </div>
    @endif

    @if($phone ?? false)
        <div>
            <flux:heading size="sm" class="text-gray-500">
                {{ __('Phone number') }}
            </flux:heading>
            <p class="text-base font-medium">
                {{ $phone }}
            </p>
        </div>
    @endif
</div>

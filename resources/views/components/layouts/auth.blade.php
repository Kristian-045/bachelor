<x-layouts.app :title="$title ?? null">
    <div class="flex flex-col items-center justify-center min-h-[calc(100vh-80px)] px-4 pb-10">
        <div class="w-full max-w-md flex flex-col gap-6">
            <x-card class="md:p-6">
                {{ $slot }}
            </x-card>
        </div>
    </div>
</x-layouts.app>

<x-layouts.app :title="$title ?? null" :showFooter="false">
    <div class="flex flex-col min-h-[calc(100vh-80px)]">
        <div class="flex-grow flex flex-col items-center justify-center p-6 md:p-10">
            <div class="w-full max-w-md flex flex-col gap-6">
                <x-card>
                    {{ $slot }}
                </x-card>
            </div>
        </div>

        @include('partials.footer')
    </div>
</x-layouts.app>

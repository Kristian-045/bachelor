<x-layouts.app.main :title="$title ?? null">
    <div class="pt-2 flex-1 flex flex-col">
        {{ $slot }}
    </div>
</x-layouts.app.main>

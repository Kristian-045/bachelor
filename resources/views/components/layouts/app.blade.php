@props(['title' => null, 'showFooter' => true])
<x-layouts.app.main :title="$title ?? null" :showFooter="$showFooter">
    <div class="pt-4">
        {{ $slot }}
    </div>
</x-layouts.app.main>

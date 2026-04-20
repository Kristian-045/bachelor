<x-layouts.app.main :title="$title ?? null" :showFooter="false">
    <div class=" flex-1 lg:flex lg:overflow-hidden">
        <div class="lg:w-[300px] shrink-0 box-padding lg:border-r lg:border-r-zinc-100 dark:lg:border-r-zinc-600
                dark:lg:shadow-lg/40 lg:shadow-md/10 pt-3 overflow-y-auto
                lg:overflow-y-auto lg:h-[calc(100vh-64px)]">
            {{ $sidebar }}
        </div>
        <div class="w-full flex flex-col lg:overflow-y-auto lg:h-[calc(100vh-64px)]">
            <div class="pt-3 flex-grow">
                {{ $content }}
            </div>

            @include('partials.footer')
        </div>
    </div>
    {{ $slot }}
</x-layouts.app.main>

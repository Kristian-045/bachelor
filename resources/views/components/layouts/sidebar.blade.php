<x-layouts.app.main :title="$title ?? null">
    <div class=" flex-1 flex flex-col">
        <div class="flex-1 grid w-full">
            <div class="lg:flex w-[100vw] h-full">
                <div class="lg:w-[300px] shrink-0 box-padding border-r border-r-zinc-100 dark:border-r-zinc-600
                dark:lg:shadow-lg/40 lg:shadow-md/10 pt-3 overflow-y-auto">
                    {{ $sidebar }}
                </div>
                <div class="w-full overflow-y-auto pt-3">
                    <div class="overflow-hidden box-padding">
                        {{ $content }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app.main>

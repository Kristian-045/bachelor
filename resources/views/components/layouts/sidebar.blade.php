<x-layouts.app.main :title="$title ?? null">
    <div class="pt-2 flex-1 flex flex-col">
        <div class="flex-1 grid w-full">
            <div class="lg:flex w-[100vw] h-full">
                <div class="lg:w-[300px] shrink-0 box-padding border-r dark:border-r-zinc-600 border-r-zinc-200
                shadow-md">
                    {{ $sidebar }}
                </div>
                <div class="w-full overflow-y-auto p-4">
                    <div class="overflow-hidden">
                        {{ $content }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app.main>

@php
    $start = config('reservation.start_time_hour');
    $end = config('reservation.end_time_hour');
    $time_hours = range($start, $end);
@endphp

<div class="flex gap-2 animate-pulse">
    <div class="w-8 md:w-10 relative">
        <div class="pt-[50px] md:pt-13 absolute">
            @for($i = 0; $i < count($time_hours); $i++)
                <div class="h-14">
                    <div class="h-4 w-10 bg-zinc-300 dark:bg-zinc-700 rounded"></div>
                </div>
            @endfor
        </div>
    </div>
    {{--    grid --}}
    <div class="flex-1 overflow-x-auto snap-x snap-mandatory lg:overflow-x-visible lg:snap-none scroll-smooth">
        <div class="flex lg:grid lg:grid-cols-7 mb-4 relative
        divide-x divide-zinc-400
        border-x border-zinc-400
        w-[350%] md:w-[233.33%] lg:w-auto">
            @for($i = 0; $i < 7; $i++)
                <div
                    @class([ 'flex-1 grid grid-cols-1 relative snap-start'])>
                    {{-- header of calendar --}}
                    <div @class(["text-center pb-2 border-b border-b-zinc-400
                                sticky lg:top-0 top-16 bg-base-100 z-2"]
                    )>
                    <div class="flex flex-col items-center">
                        <div class="h-5 w-5 bg-zinc-300 dark:bg-zinc-700 rounded mb-2 mt-2"></div>
                        <div class="h-4 w-5 bg-zinc-300 dark:bg-zinc-700 rounded"></div>
                    </div>
                </div>

                {{-- hour grid --}}
                @for ($j = 0; $j < count($time_hours)-1; $j++)
                    <div
                        class="h-14 border-b border-dashed border-zinc-400
                    grid grid-cols-1 divide-y divide-dashed divide-zinc-200 dark:divide-zinc-600 ">
                        <div></div>
                        <div></div>
                    </div>
                @endfor


            </div>
        @endfor
    </div>
</div>

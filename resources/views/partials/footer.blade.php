<footer
    class="box-padding flex flex-col md:flex-row items-center justify-between
    gap-4 w-full py-5 bg-zinc-50 dark:bg-zinc-800 text-sm
    border-t border-zinc-200 dark:border-zinc-700 mt-6 ">

    <div class="flex flex-wrap items-center justify-center text-zinc-700 dark:text-zinc-300 ">

        <flux:text class="text-center ">
            Copyright &copy; {{ date('Y') }} {{ config('app.name') }}
        </flux:text>
        <div class="flex flex-wrap items-center ">
            <span class="w-[2px] h-[2px] rounded-full bg-white mx-2"></span>
            <flux:link href="{{ route('privacy-policy') }}"
                       variant="subtle"
                       :external="true">
                {{ __('legal.privacy_policy') }}
            </flux:link>

            <span class="w-[2px] h-[2px] rounded-full bg-white mx-2"></span>

            <flux:link href="{{ route('terms') }}"
                       variant="subtle"
                       :external="true">
                {{ __('legal.terms_and_conditions') }}
            </flux:link>
        </div>

    </div>

    <flux:text class="[&:has(a:hover)_svg]:text-red-500">
        {{ __('footer.made_with') }}
        <flux:icon.heart class="inline transition-colors duration-300" variant="micro"/>
        @if( __('footer.by') !== "\u{A0}")
            {{ __('footer.by') }}
        @endif
        <flux:link href="https://sl-web.sk/"
                   :external="true">
            Kristián Kaleta
        </flux:link>
    </flux:text>
</footer>

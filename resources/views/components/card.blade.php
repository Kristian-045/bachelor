@props([
    'hoverable' => false,
    'class' => '',
    'scrollable'=>true
])

<div @class([
    // base
    'bg-white dark:bg-zinc-800 border border-zinc-200 border-b-zinc-300/80 dark:border-zinc-600 shadow-md w-full
    rounded-lg p-4 w-full',

    'overflow-x-auto'=>$scrollable,
    // hover
    'hover:bg-zinc-50 dark:hover:bg-zinc-700/75 hover:border-zinc-200 dark:hover:border-zinc-600' => $hoverable,

    $class,
])>
    {{ $slot }}
</div>

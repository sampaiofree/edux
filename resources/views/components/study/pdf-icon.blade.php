@props(['tone' => 'red'])

<span {{ $attributes->class('relative inline-flex h-9 w-8 shrink-0 justify-center text-[#0b2252]') }} aria-hidden="true">
    <x-study.icon name="file" class="h-full w-full" />
    <span @class(['absolute bottom-0 rounded px-[3px] py-px text-[9px] font-bold leading-tight text-white', 'bg-red-600' => $tone === 'red', 'bg-green-700' => $tone === 'green'])>PDF</span>
</span>

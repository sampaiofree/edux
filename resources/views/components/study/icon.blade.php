@props(['name'])

<svg {{ $attributes->class('shrink-0') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('book') <path d="M12 6a9 9 0 0 0-9-1v14a9 9 0 0 1 9 1 9 9 0 0 1 9-1V5a9 9 0 0 0-9 1Zm0 0v14"/> @break
        @case('briefcase') <rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V4h8v3M3 12h18m-11 0v2h4v-2"/> @break
        @case('home') <path d="m3 10 9-7 9 7m-2-1v11H5V9m5 11v-6h4v6"/> @break
        @case('bell') <path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Zm-8 12a2 2 0 0 0 4 0"/> @break
        @case('user') <circle cx="12" cy="7" r="4"/><path d="M4 22v-2a8 8 0 0 1 16 0v2Z"/> @break
        @case('play') <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m10 9 5 3-5 3Z"/> @break
        @case('award') <circle cx="12" cy="9" r="6"/><path d="m8 14-3 7 4-1 2 2 1-7m4-1 3 7-4-1-2 2-1-7"/> @break
        @case('layers') <path d="m12 3 10 5-10 5L2 8l10-5ZM2 12l10 5 10-5M2 16l10 5 10-5"/> @break
        @case('check') <circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/> @break
        @case('info') <circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/> @break
        @case('chart') <path d="M5 14h2v5H5zm6-4h2v9h-2zm6-5h2v14h-2z" fill="currentColor" stroke="none"/> @break
        @case('up') <path d="m6 15 6-6 6 6"/> @break
        @case('left') <path d="m15 5-7 7 7 7"/> @break
        @case('right') <path d="m9 5 7 7-7 7"/> @break
        @case('menu') <path d="M4 6h16M4 12h16M4 18h16"/> @break
        @case('download') <path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/> @break
        @case('fullscreen') <path d="M9 4H4v5m11-5h5v5M4 15v5h5m11-5v5h-5"/> @break
        @case('reset') <path d="M4 5v5h5M4 10a8 8 0 1 1 .7 7"/> @break
        @case('zoom-in') <circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5m-13-10.5h5m-2.5-2.5v5"/> @break
        @case('zoom-out') <circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5m-13-10.5h5"/> @break
        @case('file') <path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9Zm0 0v6h6"/> @break
    @endswitch
</svg>

@props([
    'name' => '',
    'size' => 20,
    'strokeWidth' => 1.8,
])

{{-- Inline-SVG icon set — mirrors petshop/react src/components/ui/IconBase.tsx --}}
<svg
    width="{{ $size }}"
    height="{{ $size }}"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="{{ $strokeWidth }}"
    stroke-linecap="round"
    stroke-linejoin="round"
    {{ $attributes->merge(['class' => 'shrink-0']) }}
>
    @switch($name)
        @case('dashboard')
            <rect x="3" y="3" width="7" height="9" rx="1" />
            <rect x="14" y="3" width="7" height="5" rx="1" />
            <rect x="14" y="12" width="7" height="9" rx="1" />
            <rect x="3" y="16" width="7" height="5" rx="1" />
            @break
        @case('grid')
            <rect x="3" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" />
            <rect x="14" y="14" width="7" height="7" rx="1" />
            @break
        @case('user')
            <circle cx="12" cy="8" r="4" />
            <path d="M4 21c0-4 4-7 8-7s8 3 8 7" />
            @break
        @case('users')
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            @break
        @case('settings')
            <circle cx="12" cy="12" r="3" />
            <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3h0a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8v0a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
            @break
        @case('logout')
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            <polyline points="16 17 21 12 16 7" />
            <line x1="21" y1="12" x2="9" y2="12" />
            @break
        @case('search')
            <circle cx="11" cy="11" r="7" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
            @break
        @case('bell')
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
            <path d="M13.7 21a2 2 0 0 1-3.4 0" />
            @break
        @case('sun')
            <circle cx="12" cy="12" r="5" />
            <line x1="12" y1="1" x2="12" y2="3" />
            <line x1="12" y1="21" x2="12" y2="23" />
            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
            <line x1="1" y1="12" x2="3" y2="12" />
            <line x1="21" y1="12" x2="23" y2="12" />
            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36" />
            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22" />
            @break
        @case('moon')
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
            @break
        @case('menu')
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="18" x2="21" y2="18" />
            @break
        @case('x')
            <line x1="18" y1="6" x2="6" y2="18" />
            <line x1="6" y1="6" x2="18" y2="18" />
            @break
        @case('chevron-down')
            <polyline points="6 9 12 15 18 9" />
            @break
        @case('chevron-right')
            <polyline points="9 18 15 12 9 6" />
            @break
        @case('chevron-left')
            <polyline points="15 18 9 12 15 6" />
            @break
        @case('arrow-up')
            <line x1="12" y1="19" x2="12" y2="5" />
            <polyline points="5 12 12 5 19 12" />
            @break
        @case('arrow-down')
            <line x1="12" y1="5" x2="12" y2="19" />
            <polyline points="19 12 12 19 5 12" />
            @break
        @case('arrow-right')
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
            @break
        @case('arrow-left')
            <line x1="19" y1="12" x2="5" y2="12" />
            <polyline points="12 19 5 12 12 5" />
            @break
        @case('check')
            <polyline points="20 6 9 17 4 12" />
            @break
        @case('check-circle')
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
            <polyline points="22 4 12 14.01 9 11.01" />
            @break
        @case('eye')
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
            <circle cx="12" cy="12" r="3" />
            @break
        @case('eye-off')
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
            <line x1="1" y1="1" x2="23" y2="23" />
            @break
        @case('plus')
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
            @break
        @case('minus')
            <line x1="5" y1="12" x2="19" y2="12" />
            @break
        @case('edit')
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
            @break
        @case('trash')
            <polyline points="3 6 5 6 21 6" />
            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
            <line x1="10" y1="11" x2="10" y2="17" />
            <line x1="14" y1="11" x2="14" y2="17" />
            @break
        @case('mail')
            <path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" />
            <polyline points="22 6 12 13 2 6" />
            @break
        @case('lock')
            <rect x="3" y="11" width="18" height="11" rx="2" />
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            @break
        @case('trending-up')
            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
            <polyline points="17 6 23 6 23 12" />
            @break
        @case('dollar')
            <line x1="12" y1="1" x2="12" y2="23" />
            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
            @break
        @case('credit-card')
            <rect x="1" y="4" width="22" height="16" rx="2" />
            <line x1="1" y1="10" x2="23" y2="10" />
            @break
        @case('package')
            <line x1="16.5" y1="9.4" x2="7.5" y2="4.21" />
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
            <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
            <line x1="12" y1="22.08" x2="12" y2="12" />
            @break
        @case('chart')
            <line x1="3" y1="21" x2="21" y2="21" />
            <rect x="5" y="11" width="3" height="9" rx="0.5" />
            <rect x="10.5" y="6" width="3" height="14" rx="0.5" />
            <rect x="16" y="14" width="3" height="6" rx="0.5" />
            @break
        @case('activity')
            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
            @break
        @case('tag')
            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
            <circle cx="7" cy="7" r="1.5" fill="currentColor" />
            @break
        @case('info')
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="16" x2="12" y2="12" />
            <line x1="12" y1="8" x2="12.01" y2="8" />
            @break
        @case('cookie')
            <path d="M21 12c0 5-4 9-9 9s-9-4-9-9 4-9 9-9c0 .3 0 .6.05.88a3.5 3.5 0 0 0 3.62 3.62c.27.04.55.05.83.05A3.5 3.5 0 0 0 19.5 11c.5.3 1 .5 1.5.5z" />
            <circle cx="9" cy="11" r="1" fill="currentColor" />
            <circle cx="14" cy="16" r="1" fill="currentColor" />
            <circle cx="9" cy="16" r="0.7" fill="currentColor" />
            <circle cx="15.5" cy="11.5" r="0.7" fill="currentColor" />
            @break
        @case('star')
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
            @break
        @case('shield')
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
            @break
        @case('shield-check')
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
            <polyline points="9 11 11 13 15 9" />
            @break
        @case('globe')
            <circle cx="12" cy="12" r="10" />
            <line x1="2" y1="12" x2="22" y2="12" />
            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
            @break
        @case('download')
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
            <polyline points="7 10 12 15 17 10" />
            <line x1="12" y1="15" x2="12" y2="3" />
            @break
        @case('filter')
            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="10" />
            <polyline points="12 6 12 12 16 14" />
            @break
        @case('map-pin')
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
            <circle cx="12" cy="10" r="3" />
            @break
        @case('phone')
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" />
            @break
        @case('refresh-cw')
            <polyline points="23 4 23 10 17 10" />
            <polyline points="1 20 1 14 7 14" />
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15" />
            @break
        @case('home')
            <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z" />
            @break
        @case('stethoscope')
            <path d="M4.5 3v5a4 4 0 0 0 8 0V3" />
            <path d="M4.5 3H3m1.5 0H6m6.5 0H11m1.5 0H14" />
            <path d="M8.5 12v3a5 5 0 0 0 10 0v-2" />
            <circle cx="18.5" cy="11" r="2" />
            @break
        @case('syringe')
            <path d="m18 2 4 4" />
            <path d="m17 7 3-3" />
            <path d="M19 9 8.7 19.3c-.5.5-1 .7-1.7.7H4v-3c0-.7.2-1.2.7-1.7L15 5" />
            <path d="m9 11 4 4" />
            <path d="m6 14 4 4" />
            <path d="m2 22 3-3" />
            @break
        @case('clipboard')
            <rect x="8" y="3" width="8" height="4" rx="1" />
            <path d="M16 5h1.5A1.5 1.5 0 0 1 19 6.5v13A1.5 1.5 0 0 1 17.5 21h-11A1.5 1.5 0 0 1 5 19.5v-13A1.5 1.5 0 0 1 6.5 5H8" />
            <line x1="9" y1="11" x2="15" y2="11" />
            <line x1="9" y1="15" x2="13" y2="15" />
            @break
        @case('pill')
            <path d="M10.5 20.5a4.95 4.95 0 0 1-7-7l6-6a4.95 4.95 0 0 1 7 7z" />
            <path d="m8.5 8.5 7 7" />
            @break
        @case('alert-triangle')
            <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
            <line x1="12" y1="9" x2="12" y2="13" />
            <line x1="12" y1="17" x2="12.01" y2="17" />
            @break
        @case('calendar')
            <rect x="3" y="4" width="18" height="18" rx="2" />
            <line x1="16" y1="2" x2="16" y2="6" />
            <line x1="8" y1="2" x2="8" y2="6" />
            <line x1="3" y1="10" x2="21" y2="10" />
            @break
        @case('play')
            <polygon points="6 4 20 12 6 20 6 4" fill="currentColor" stroke="none" />
            @break
        @case('video')
            <path d="m23 7-7 5 7 5V7z" />
            <rect x="1" y="5" width="15" height="14" rx="2" />
            @break
        {{-- ===== Pet shop / vet icons ===== --}}
        @case('paw')
            <circle cx="5.5" cy="11" r="1.8" />
            <circle cx="9.5" cy="6.5" r="1.8" />
            <circle cx="14.5" cy="6.5" r="1.8" />
            <circle cx="18.5" cy="11" r="1.8" />
            <path d="M12 11.5c-2.5 0-4.7 1.7-5.4 4.1-.5 1.7.8 3.4 2.6 3.4.9 0 1.8-.4 2.8-.4s1.9.4 2.8.4c1.8 0 3.1-1.7 2.6-3.4-.7-2.4-2.9-4.1-5.4-4.1z" />
            @break
        @case('dog')
            <path d="M10 5.2 7.5 3.5C6.6 2.9 5.4 3.5 5.4 4.6V8" />
            <path d="M14 5.2 16.5 3.5c.9-.6 2.1 0 2.1 1.1V8" />
            <path d="M5.4 8c-1 1-1.4 2.4-1.4 3.8V15a4 4 0 0 0 4 4h8a4 4 0 0 0 4-4v-3.2c0-1.4-.4-2.8-1.4-3.8" />
            <path d="M9 13h.01" />
            <path d="M15 13h.01" />
            <path d="M12 16c-.8 0-1.5.5-1.5 1.2 0 .5.4.8.9.8h1.2c.5 0 .9-.3.9-.8 0-.7-.7-1.2-1.5-1.2z" />
            @break
        @case('cat')
            <path d="M5 4 7.5 8" />
            <path d="M19 4 16.5 8" />
            <path d="M5 4v4.5C5 5.5 8 4 12 4s7 1.5 7 4.5V4" />
            <path d="M4.5 11.5C4.5 16 7.8 19 12 19s7.5-3 7.5-7.5C19.5 9 16.5 8 12 8s-7.5 1-7.5 3.5z" />
            <path d="M9.5 12h.01" />
            <path d="M14.5 12h.01" />
            <path d="M12 14.5v1" />
            <path d="m9.5 16 2.5.8 2.5-.8" />
            @break
        @case('bone')
            <path d="M17 10c1.7 0 3-1.3 3-3 0-1.3-.9-2.4-2.1-2.8C17.6 3 16.5 2.5 15.5 2.5c-1.7 0-3 1.3-3 3 0 .5.1 1 .4 1.4l-2 2c-.4-.3-.9-.4-1.4-.4-1.7 0-3 1.3-3 3 0-1-.5-2.1-1.7-2.4C3.4 11.3 2.5 12.4 2.5 13.7c0 1.7 1.3 3 3 3 1.3 0 2.4-.9 2.8-2.1.4 1.2 1.5 2.1 2.8 2.1 1.7 0 3-1.3 3-3 0-.5-.1-1-.4-1.4l2-2c.4.3.9.4 1.4.4z" />
            @break
        @case('scissors')
            <circle cx="6" cy="6" r="3" />
            <circle cx="6" cy="18" r="3" />
            <line x1="20" y1="4" x2="8.12" y2="15.88" />
            <line x1="14.47" y1="14.48" x2="20" y2="20" />
            <line x1="8.12" y1="8.12" x2="12" y2="12" />
            @break
        @case('droplet')
            <path d="M12 2.5 6.3 8.2a8 8 0 1 0 11.4 0z" />
            @break
        @case('bath')
            <path d="M4 12V6a2 2 0 0 1 2-2 2 2 0 0 1 2 2" />
            <line x1="6" y1="9" x2="6" y2="9.01" />
            <path d="M3 12h18v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4z" />
            <line x1="7" y1="19" x2="6" y2="21" />
            <line x1="17" y1="19" x2="18" y2="21" />
            @break
        @case('cart')
        @case('shopping-cart')
            <circle cx="9" cy="21" r="1.5" />
            <circle cx="18" cy="21" r="1.5" />
            <path d="M2.5 3h2l2.2 12.2a1.5 1.5 0 0 0 1.5 1.3h9.3a1.5 1.5 0 0 0 1.5-1.2L21.5 7H6" />
            @break
        @case('heart')
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z" />
            @break
        @case('heart-filled')
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z" fill="currentColor" stroke="none" />
            @break
        @case('share')
            <circle cx="18" cy="5" r="3" />
            <circle cx="6" cy="12" r="3" />
            <circle cx="18" cy="19" r="3" />
            <line x1="8.6" y1="13.5" x2="15.4" y2="17.5" />
            <line x1="15.4" y1="6.5" x2="8.6" y2="10.5" />
            @break
        @case('image')
            <rect x="3" y="3" width="18" height="18" rx="2" />
            <circle cx="8.5" cy="8.5" r="1.5" />
            <polyline points="21 15 16 10 5 21" />
            @break
        @case('truck')
            <rect x="1" y="3" width="15" height="13" rx="1" />
            <path d="M16 8h4l3 3v5h-7z" />
            <circle cx="5.5" cy="18.5" r="2" />
            <circle cx="18.5" cy="18.5" r="2" />
            @break
    @endswitch
</svg>

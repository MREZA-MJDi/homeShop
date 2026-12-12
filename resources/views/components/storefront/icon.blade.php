@props(['name', 'size' => 20])
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
    @switch($name)
        @case('logo')
            <path d="M12 2.5C7.3 7.2 4.8 10.7 4.8 14.3a7.2 7.2 0 0 0 14.4 0C19.2 10.7 16.7 7.2 12 2.5Z"/><path d="M12 7v13M12 13c-1.7-1.9-3.4-2.8-5.1-2.9M12 16c1.7-2.2 3.4-3.4 5.1-3.6"/>
            @break
        @case('search')
            <circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/>
            @break
        @case('user')
            <circle cx="12" cy="8" r="4"/><path d="M4 21c.7-4.1 3.4-6.2 8-6.2s7.3 2.1 8 6.2"/>
            @break
        @case('cart')
            <path d="M2.5 3.5h2l2.3 11.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.5L21 8H6"/><path d="M9 20h.01M18 20h.01"/>
            @break
        @case('heart')
            <path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.2a4.8 4.8 0 0 1 8.8 2.6Z"/>
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14"/>
            @break
        @case('minus')
            <path d="M5 12h14"/>
            @break
        @case('arrow-left')
            <path d="M19 12H5m7 7-7-7 7-7"/>
            @break
        @case('arrow-right')
            <path d="M5 12h14m-7-7 7 7-7 7"/>
            @break
        @case('chevron-left')
            <path d="m15 18-6-6 6-6"/>
            @break
        @case('chevron-right')
            <path d="m9 18 6-6-6-6"/>
            @break
        @case('close')
            <path d="m6 6 12 12M18 6 6 18"/>
            @break
        @case('menu')
            <path d="M3 6h18M3 12h18M3 18h18"/>
            @break
        @case('truck')
            <path d="M2.5 6h11v11h-11zM13.5 10h4l4 4v3h-8z"/><circle cx="7" cy="19" r="2"/><circle cx="18" cy="19" r="2"/>
            @break
        @case('shield-check')
            <path d="M12 3 20 6v5c0 5-3.3 8-8 10-4.7-2-8-5-8-10V6z"/><path d="m8 12 2.5 2.5L16 9"/>
            @break
        @case('headset')
            <path d="M4 13v-2a8 8 0 0 1 16 0v2"/><path d="M4 13h3v6H6a2 2 0 0 1-2-2zM20 13h-3v6h1a2 2 0 0 0 2-2zM17 19c-1 2-3 2-5 2"/>
            @break
        @case('box')
            <path d="m12 3 9 4.5v9L12 21l-9-4.5v-9L12 3Z"/><path d="m3.5 7.7 8.5 4.5 8.5-4.5M12 12.2V21"/>
            @break
        @case('kitchen')
            <path d="M4 12h16l-1 8H5l-1-8ZM7 12V8a5 5 0 0 1 10 0v4M8 15h8M10 18h4"/>
            @break
        @case('appliances')
            <path d="M6 3h12v18H6zM8.5 6h7M9 10h6M9 14h6M10 18h4"/>
            @break
        @case('cleaning')
            <path d="m5 17 8-8 3 3-8 8H5zM12 6l2-2 4 4-2 2M4 21h16M17 14l3 3"/>
            @break
        @case('sofa')
            <path d="M4 12V9a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3M3 12a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6H3zM5 18v2M19 18v2"/>
            @break
        @case('plates')
            <circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="5.5"/><path d="M12 2v2M21 12h-2"/>
            @break
        @case('personal')
            <path d="M8 3h8v18H8zM10 7h4M10 11h4M10 15h4M10 18h2"/>
            @break
        @case('filter')
            <path d="M3 5h18l-7 8v5l-4 2v-7L3 5Z"/>
            @break
        @case('sort')
            <path d="M8 5v14m0 0-4-4m4 4 4-4M16 19V5m0 0-4 4m4-4 4 4"/>
            @break
        @case('grid')
            <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
            @break
        @case('list')
            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
            @break
        @case('compare')
            <path d="M8 4H4v16h4M16 4h4v16h-4M8 8h8M8 12h8M8 16h8"/>
            @break
        @case('trash')
            <path d="M4 7h16M10 11v6M14 11v6M6 7l1 14h10l1-14M9 7V4h6v3"/>
            @break
        @case('check')
            <path d="m5 12 4 4L19 6"/>
            @break
        @case('check-circle')
            <circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16.5 8"/>
            @break
        @case('credit-card')
            <rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M7 15h4"/>
            @break
        @case('map-pin')
            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>
            @break
        @case('phone')
            <path d="M7 3h3l1.5 5-2 1.5a15 15 0 0 0 5 5l1.5-2 5 1.5v3c0 1.2-1 2.2-2.2 2.2C10 19.2 4.8 14 4.8 6.2 4.8 5 5.8 4 7 4Z"/>
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>
            @break
        @case('package')
            <path d="m12 3 8 4v10l-8 4-8-4V7l8-4Z"/><path d="m4.5 7.2 7.5 4 7.5-4M12 11.2V21"/>
            @break
        @case('receipt')
            <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 8h6M9 12h6M9 16h3"/>
            @break
        @case('logout')
            <path d="M10 4H5v16h5M14 8l4 4-4 4M8 12h10"/>
            @break
        @case('edit')
            <path d="m4 16.5-.8 4.3 4.3-.8L19 8.5 15.5 5 4 16.5Z"/><path d="m13.8 6.7 3.5 3.5"/>
            @break
        @case('eye')
            <path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/>
            @break
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4M17 3v4M3 10h18M7 14h3M7 17h3"/>
            @break
        @case('star')
            <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/>
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
            @break
        @case('refresh')
            <path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.5 9a7 7 0 0 1 12-2L20 12M4 12l2.5 5a7 7 0 0 0 12-2"/>
            @break
        @case('gift')
            <path d="M3 9h18v12H3zM2 6h20v3H2zM12 6v15M12 6H8a2 2 0 1 1 2-2c0 1.2 2 2 2 2Zm0 0h4a2 2 0 1 0-2-2c0 1.2-2 2-2 2Z"/>
            @break
        @case('instagram')
            <rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>
            @break
        @case('send')
            <path d="m21 3-7.2 18-3.5-7.3L3 10.2 21 3Z"/><path d="M10.3 13.7 21 3"/>
            @break
        @case('warning')
            <path d="M10.3 3.8 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.8a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/>
            @break
        @case('camera')
            <path d="M4 7h3l2-2h6l2 2h3v13H4z"/><circle cx="12" cy="13" r="4"/>
            @break
        @case('store')
            <path d="M4 10v10h16V10M3 10l2-6h14l2 6M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M9 20v-6h6v6"/>
            @break
        @case('wallet')
            <path d="M4 6h15a2 2 0 0 1 2 2v11H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h13M2 8h19M16 13h5"/><path d="M16.5 13h.01"/>
            @break
        @default
            <path d="M12 3 14.5 9.5 21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5L12 3Z"/>
    @endswitch
</svg>

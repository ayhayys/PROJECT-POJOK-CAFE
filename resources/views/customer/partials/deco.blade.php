@switch($type)
    @case('bean')
        <svg viewBox="0 0 40 40" class="h-full w-full drop-shadow-lg">
            <ellipse cx="20" cy="20" rx="12" ry="17" fill="#5A3520"/>
            <ellipse cx="20" cy="20" rx="12" ry="17" fill="url(#beanShine)" opacity="0.5"/>
            <path d="M20 4 C 13 13, 27 27, 20 36" stroke="#2E1A0F" stroke-width="2.5" fill="none" stroke-linecap="round"/>
            <defs>
                <radialGradient id="beanShine" cx="0.35" cy="0.3" r="0.6">
                    <stop offset="0" stop-color="#A8714A"/>
                    <stop offset="1" stop-color="#5A3520" stop-opacity="0"/>
                </radialGradient>
            </defs>
        </svg>
        @break

    @case('oreo')
        <svg viewBox="0 0 40 40" class="h-full w-full drop-shadow-lg">
            <circle cx="20" cy="20" r="17" fill="#1F1310"/>
            <circle cx="20" cy="20" r="17" fill="none" stroke="#F3EDE4" stroke-width="2.2" stroke-dasharray="3 2.2" opacity="0.9"/>
            <circle cx="20" cy="20" r="12.5" fill="none" stroke="#3A2620" stroke-width="1.5"/>
            <circle cx="20" cy="20" r="7" fill="none" stroke="#3A2620" stroke-width="1.5"/>
            <circle cx="20" cy="9.5" r="1.3" fill="#3A2620"/>
            <circle cx="20" cy="30.5" r="1.3" fill="#3A2620"/>
            <circle cx="9.5" cy="20" r="1.3" fill="#3A2620"/>
            <circle cx="30.5" cy="20" r="1.3" fill="#3A2620"/>
        </svg>
        @break

    @case('redvelvet')
        <svg viewBox="0 0 40 40" class="h-full w-full drop-shadow-lg">
            <rect x="7" y="12" width="26" height="22" rx="4" fill="#9B1B30"/>
            <rect x="7" y="12" width="26" height="22" rx="4" fill="none" stroke="#6E1222" stroke-width="1.5"/>
            <path d="M6 14 q4 -6 8 0 q3 -5 6 0 q3 -5 6 0 q4 -6 8 0 v-3 a5 5 0 0 0 -5 -5 h-18 a5 5 0 0 0 -5 5z" fill="#F7EFE6"/>
            <circle cx="14" cy="23" r="1.2" fill="#C2334A"/>
            <circle cx="24" cy="27" r="1.2" fill="#C2334A"/>
            <circle cx="27" cy="20" r="1" fill="#C2334A"/>
        </svg>
        @break

    @case('leaf')
        <svg viewBox="0 0 40 40" class="h-full w-full drop-shadow-lg">
            <path d="M6 34 C 6 14, 18 5, 35 5 C 35 22, 26 34, 6 34 Z" fill="#4C8B3A"/>
            <path d="M6 34 C 16 24, 24 15, 33 7" stroke="#2F5E22" stroke-width="2" fill="none" stroke-linecap="round"/>
        </svg>
        @break

    @default
        <svg viewBox="0 0 40 40" class="h-full w-full">
            <path d="M20 3 L23 17 L37 20 L23 23 L20 37 L17 23 L3 20 L17 17 Z" fill="#D97D54" opacity="0.8"/>
        </svg>
@endswitch

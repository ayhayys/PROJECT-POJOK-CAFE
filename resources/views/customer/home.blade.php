@extends('layouts.customer')

@section('hero')
<section class="relative w-full min-h-svh bg-cover bg-center"
     style="background-image: url('{{ asset('images/banner-cafe.jpg') }}');">

    <div class="absolute inset-0 bg-black bg-opacity-60"></div>
    <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-b from-transparent to-darkBg"></div>

    <div class="relative z-10 flex flex-col items-center justify-center min-h-svh text-center px-4 pt-20 pb-24">
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-4">Welcome to Pojok Cafe</h1>
        <p class="text-gray-300 text-sm md:text-lg max-w-2xl mb-8">
            Pesan dan reservasi meja untuk pengalaman berbuka puasa terbaik anda, dan jadilah bagian dari keluarga kami.
        </p>
        <a href="{{ route('menu') }}" class="bg-primary hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-full transition shadow-lg">
            Lihat Menu
        </a>
    </div>

    <a href="#menu-populer" class="absolute bottom-8 left-1/2 z-10 -translate-x-1/2 flex flex-col items-center text-xs text-gray-300 hover:text-primary transition" aria-label="Lihat Menu Populer">
        <span class="mb-1">Menu Populer</span>
        <svg class="w-6 h-6 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
    </a>
</section>
@endsection

@section('content')
@php
    $decoFor = function ($menu) {
        $name = strtolower($menu->name);
        $category = strtolower($menu->category->name ?? '');

        return match (true) {
            str_contains($name, 'oreo') || str_contains($name, 'cookie') => 'oreo',
            str_contains($name, 'red velvet') => 'redvelvet',
            str_contains($name, 'matcha') => 'leaf',
            $category === 'coffee' || (bool) preg_match('/kopi|coffee|latte|espresso|americano|cappuccino/', $name) => 'bean',
            $category === 'food' => 'leaf',
            default => 'sparkle',
        };
    };

    $decoSpots = [
        ['top' => '6%',  'left' => '5%',  'size' => 52, 'delay' => '0s',   'rotate' => -20],
        ['top' => '4%',  'left' => '62%', 'size' => 34, 'delay' => '1.2s', 'rotate' => 35],
        ['top' => '86%', 'left' => '8%',  'size' => 42, 'delay' => '0.6s', 'rotate' => 15],
        ['top' => '88%', 'left' => '58%', 'size' => 30, 'delay' => '2s',   'rotate' => -40],
        ['top' => '10%', 'left' => '90%', 'size' => 40, 'delay' => '1.6s', 'rotate' => 60],
        ['top' => '78%', 'left' => '92%', 'size' => 48, 'delay' => '0.3s', 'rotate' => -10],
    ];
@endphp

<section id="menu-populer" class="relative overflow-hidden scroll-mt-24 py-16 lg:py-24"
         x-data="{ active: 0 }">

    @if($popularMenus->isEmpty())
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-400">Belum ada menu populer.</div>
    @else
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_center,_rgba(217,125,84,0.18),_transparent_60%)]"></div>

    <div class="pointer-events-none absolute inset-x-0 top-1/2 -translate-y-1/2 select-none overflow-hidden" aria-hidden="true">
        @foreach($popularMenus as $menu)
            <p x-show="active === {{ $loop->index }}" x-cloak
               x-transition:enter="transition ease-out duration-700"
               x-transition:enter-start="opacity-0 translate-x-12"
               x-transition:enter-end="opacity-100 translate-x-0"
               class="whitespace-nowrap text-center font-serif text-[22vw] leading-none text-white/[0.04] lg:text-[13vw]">
                {{ $menu->name }}
            </p>
        @endforeach
    </div>

    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        @foreach($popularMenus as $menu)
            @php $deco = $decoFor($menu); @endphp
            <div x-show="active === {{ $loop->index }}" x-cloak
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 scale-75"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0">
                @foreach($decoSpots as $spot)
                    <span class="float-deco absolute {{ in_array($loop->index, [1, 2, 4, 5]) ? 'hidden md:block' : '' }}"
                          style="top: {{ $spot['top'] }}; left: {{ $spot['left'] }}; width: {{ $spot['size'] }}px; height: {{ $spot['size'] }}px; --float-delay: {{ $spot['delay'] }}; --float-rotate: {{ $spot['rotate'] }}deg;">
                        @include('customer.partials.deco', ['type' => $deco])
                    </span>
                @endforeach
            </div>
        @endforeach
    </div>

    <div class="reveal relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-center text-xs font-semibold uppercase tracking-[0.3em] text-primary mb-10 lg:mb-6">Menu Populer</p>

        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-8">

            <div class="relative order-1 mx-auto w-full max-w-xs sm:max-w-sm lg:order-2 lg:col-span-4">
                <div class="relative aspect-[3/4]">
                    <div class="absolute inset-6 rounded-full bg-primary/30 blur-3xl"></div>
                    @foreach($popularMenus as $menu)
                        <img x-show="active === {{ $loop->index }}" x-cloak
                             x-transition:enter="transition ease-out duration-700"
                             x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-300 absolute inset-0"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             @if($menu->showcase_image)
                             src="{{ asset($menu->showcase_image) }}"
                             alt="{{ $menu->name }}"
                             class="absolute inset-0 h-full w-full object-contain object-bottom drop-shadow-[0_30px_40px_rgba(0,0,0,0.65)]"
                             @else
                             src="{{ $menu->image ? asset($menu->image) : 'https://via.placeholder.com/600x800?text=No+Image' }}"
                             alt="{{ $menu->name }}"
                             class="absolute inset-0 h-full w-full rounded-[2.5rem] border border-white/10 object-cover shadow-2xl shadow-black/60"
                             @endif>
                    @endforeach
                </div>
            </div>

            <div class="relative order-2 min-h-[15rem] text-center lg:order-1 lg:col-span-4 lg:text-left">
                @foreach($popularMenus as $menu)
                    <div x-show="active === {{ $loop->index }}" x-cloak
                         x-transition:enter="transition ease-out duration-500 delay-150"
                         x-transition:enter-start="opacity-0 -translate-x-6"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-200 absolute inset-x-0 top-0"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0">
                        <span class="inline-block rounded-full border border-primary/40 bg-primary/10 px-3 py-1 text-xs font-semibold text-primary">{{ $menu->category->name ?? 'Menu' }}</span>
                        <h3 class="mt-4 font-serif text-4xl leading-tight text-white sm:text-5xl">{{ $menu->name }}</h3>
                        <p class="mx-auto mt-4 max-w-sm text-sm leading-relaxed text-gray-400 lg:mx-0">{{ $menu->description }}</p>
                        <p class="mt-5 text-2xl font-bold text-primary">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                        @if($menu->isSoldOutToday())
                            <span class="mt-6 inline-flex items-center gap-2 rounded-full border border-red-500/60 bg-red-500/10 px-6 py-2.5 text-sm font-semibold text-red-400">
                                Sold Out Hari Ini
                            </span>
                        @else
                        <button type="button"
                                @click="addToCart({ id: {{ $menu->id }}, name: @js($menu->name), price: {{ (float) $menu->price }} })"
                                class="mt-6 inline-flex items-center gap-2 rounded-full border border-white/30 px-6 py-2.5 text-sm font-semibold text-white transition hover:border-primary hover:bg-primary">
                            Order Now
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </button>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="order-3 text-center lg:col-span-4 lg:text-left">
                <p class="font-serif text-2xl italic text-white">Slow Brewed, Deserved Better</p>
                <p class="mx-auto mt-2 max-w-xs text-sm text-gray-400 lg:mx-0">Pilih menu favoritmu untuk melihat detailnya.</p>

                <div class="mt-6 flex justify-center gap-3 lg:justify-start" role="tablist" aria-label="Pilih menu populer">
                    @foreach($popularMenus as $menu)
                        <button type="button" role="tab"
                                @click="active = {{ $loop->index }}"
                                :aria-selected="(active === {{ $loop->index }}).toString()"
                                :class="active === {{ $loop->index }}
                                    ? 'ring-2 ring-primary -translate-y-1 opacity-100'
                                    : 'ring-1 ring-white/15 opacity-60 hover:opacity-100 hover:-translate-y-0.5'"
                                class="h-20 w-16 overflow-hidden rounded-2xl bg-cardBg transition duration-300 sm:h-24 sm:w-20"
                                aria-label="Tampilkan {{ $menu->name }}">
                            @if($menu->showcase_image)
                                <img src="{{ asset($menu->showcase_image) }}" alt="" class="h-full w-full object-contain p-1.5">
                            @else
                                <img src="{{ $menu->image ? asset($menu->image) : 'https://via.placeholder.com/160x200?text=No+Image' }}" alt="" class="h-full w-full object-cover">
                            @endif
                        </button>
                    @endforeach
                </div>

                <a href="{{ route('menu') }}" class="mt-8 inline-flex items-center gap-1 text-sm text-gray-300 transition hover:text-primary">
                    Lihat semua menu
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>
    </div>
    @endif
</section>

<script>
    (function () {
        const items = document.querySelectorAll('.reveal');

        if (!('IntersectionObserver' in window)) {
            items.forEach(el => el.classList.add('is-visible'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        items.forEach(el => observer.observe(el));
    })();
</script>
@endsection

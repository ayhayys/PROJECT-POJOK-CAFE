<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('Customer Dashboard', 'Pojok Cafe') }}</title>
    @vite(['resources/css/cafe.css', 'resources/js/app.js'])
</head>
<body class="bg-darkBg text-white font-sans antialiased">

    @php
        $navLinks = [
            ['route' => 'home', 'label' => 'Beranda'],
            ['route' => 'menu', 'label' => 'Daftar Menu'],
            ['route' => 'reservation', 'label' => 'Reservasi Meja'],
            ['route' => 'table.layout', 'label' => 'Denah Meja'],
        ];
        if (auth()->check()) {
            $navLinks[] = ['route' => 'history', 'label' => 'Riwayat'];
        }

        $hasHero = $__env->hasSection('hero');
    @endphp

    <header class="fixed inset-x-0 top-0 z-40 px-3 pt-3 sm:px-6 sm:pt-4"
            x-data="{ mobileOpen: false, scrolled: false }"
            x-init="scrolled = window.scrollY > 10"
            @scroll.window="scrolled = window.scrollY > 10"
            @resize.window="if (window.innerWidth >= 1024) mobileOpen = false"
            @keydown.escape.window="mobileOpen = false"
            @click.outside="mobileOpen = false">

        <nav class="mx-auto max-w-6xl rounded-full border transition-all duration-300"
             :class="scrolled || mobileOpen
                ? 'bg-darkBg/70 border-white/10 shadow-lg shadow-black/40 backdrop-blur-md'
                : 'bg-darkBg/30 border-white/5 backdrop-blur-sm'">
            <div class="flex h-14 items-center justify-between gap-2 pl-5 pr-2 sm:h-16 sm:pl-6 sm:pr-3">
                <a href="{{ route('home') }}" class="shrink-0 text-xl font-bold text-primary sm:text-2xl">Pojok Cafe</a>

                <div class="hidden items-center gap-1 lg:flex">
                    @foreach($navLinks as $link)
                        @php $isActive = request()->routeIs($link['route']); @endphp
                        <a href="{{ route($link['route']) }}"
                           @if($isActive) aria-current="page" @endif
                           class="rounded-full px-4 py-2 text-sm font-medium transition-colors duration-200 {{ $isActive ? 'bg-primary/20 text-primary ring-1 ring-primary/40' : 'text-gray-300 hover:bg-white/10 hover:text-primary' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>

                <div class="flex items-center gap-1 sm:gap-2">
                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                            @csrf
                            <button type="submit" class="rounded-full px-4 py-2 text-sm text-gray-300 transition-colors hover:bg-white/10 hover:text-white">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hidden rounded-full px-4 py-2 text-sm text-gray-300 transition-colors hover:bg-white/10 hover:text-primary sm:inline-block">Login</a>
                        <a href="{{ route('register') }}" class="hidden rounded-full bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-orange-600 sm:inline-block">Daftar</a>
                    @endauth

                    <button type="button" onclick="openCart()" class="relative rounded-full p-2.5 text-white transition-colors hover:bg-white/10 hover:text-primary" aria-label="Buka keranjang">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span id="cart_badge" class="absolute top-0.5 right-0.5 bg-primary text-white text-[10px] font-bold rounded-full h-4 w-4 flex items-center justify-center hidden"></span>
                    </button>

                    <button type="button" @click="mobileOpen = !mobileOpen" class="rounded-full p-2.5 text-white transition-colors hover:bg-white/10 hover:text-primary lg:hidden" aria-label="Buka menu navigasi" :aria-expanded="mobileOpen.toString()">
                        <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        </nav>

        <div x-show="mobileOpen" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="mx-auto mt-2 max-w-6xl rounded-3xl border border-white/10 bg-darkBg/80 p-3 shadow-lg shadow-black/40 backdrop-blur-md lg:hidden">
            <div class="space-y-1">
                @foreach($navLinks as $link)
                    @php $isActive = request()->routeIs($link['route']); @endphp
                    <a href="{{ route($link['route']) }}"
                       @if($isActive) aria-current="page" @endif
                       class="block rounded-2xl px-4 py-3 text-sm font-medium transition-colors duration-200 {{ $isActive ? 'bg-primary/20 text-primary ring-1 ring-primary/40' : 'text-gray-300 hover:bg-white/10 hover:text-primary' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="mt-3 border-t border-white/10 pt-3">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-2xl px-4 py-3 text-left text-sm font-medium text-red-400 transition-colors hover:bg-red-500/10">Logout</button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2 sm:hidden">
                        <a href="{{ route('login') }}" class="rounded-2xl border border-white/10 px-4 py-3 text-center text-sm text-gray-300 transition-colors hover:bg-white/10 hover:text-primary">Login</a>
                        <a href="{{ route('register') }}" class="rounded-2xl bg-primary px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-orange-600">Daftar</a>
                    </div>
                    <p class="hidden px-4 py-1 text-xs text-gray-400 sm:block">Login untuk reservasi meja dan melihat riwayat pesanan.</p>
                @endauth
            </div>
        </div>
    </header>

    <main class="relative min-h-screen {{ $hasHero ? '' : 'pt-24 sm:pt-28' }}">
        @yield('hero')

        @if(session('success') || $errors->any())
            <div class="max-w-4xl mx-auto px-4 space-y-3 {{ $hasHero ? 'absolute inset-x-0 top-24 z-30 sm:top-28 [&>div]:bg-darkBg/80 [&>div]:backdrop-blur-md' : 'pt-2' }}">
                @if(session('success'))
                    <div class="bg-green-500 bg-opacity-20 border border-green-500 text-green-400 p-4 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-500 bg-opacity-20 border border-red-500 text-red-500 p-4 rounded-lg">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-cardBg border-t border-borderDark py-8 text-center text-sm text-gray-400">
        &copy; 2026 Pojok Cafe. Deserves better.
    </footer>

    <div id="cartOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden transition-opacity" onclick="closeCart()"></div>

    <div id="cartSidebar" class="fixed top-0 right-0 h-full w-full sm:w-96 bg-cardBg shadow-2xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
        <div class="px-4 py-4 border-b border-borderDark flex justify-between items-center bg-darkBg">
            <h3 class="text-white font-bold text-lg flex items-center">
                <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Keranjang Pesanan
            </h3>
            <button class="text-gray-400 hover:text-red-500 transition" onclick="closeCart()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div id="cart_items_list" class="flex-1 overflow-y-auto p-4 space-y-4">
        </div>

        <form action="{{ route('checkout') }}" method="POST" id="checkoutForm" class="bg-cardBg border-t border-borderDark">
            @csrf
            <input type="hidden" name="cart_data" id="cart_data_input">
            
            <div class="p-4">
                <div class="mb-4">
                    <label class="block text-sm text-gray-300 mb-2">Tanggal Dihidangkan</label>
                    <input type="date" name="serve_date" required min="{{ now(\App\Http\Controllers\Controller::TIMEZONE)->toDateString() }}"
                           class="w-full bg-darkBg border border-borderDark rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary">
                </div>

                <div class="mb-4">
                    <label class="block text-sm text-gray-300 mb-2">Metode Pembayaran</label>
                    <select name="payment_method" required 
                            class="w-full bg-darkBg border border-borderDark rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary appearance-none">
                        <option value="cash">Bayar di Tempat (Kasir)</option>
                        <option value="transfer">Bayar Sekarang (Transfer)</option>
                    </select>
                </div>

                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-400 font-medium">Total Pembayaran:</span>
                    <span class="text-white font-bold text-xl" id="cart_total_display">Rp 0</span>
                </div>
                
                <button type="submit" class="w-full bg-primary hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition shadow-lg flex justify-center items-center">
                    Checkout Sekarang
                </button>
            </div>
        </form>
    </div>

    <script>
        let cart = JSON.parse(localStorage.getItem('kafe_cart')) || [];

        @if(session('clear_cart'))
            localStorage.removeItem('kafe_cart');
            cart = [];
        @endif

        function openCart() {
            document.getElementById('cartSidebar').classList.remove('translate-x-full');
            document.getElementById('cartOverlay').classList.remove('hidden');
            renderCart(); 
        }

        function closeCart() {
            document.getElementById('cartSidebar').classList.add('translate-x-full');
            document.getElementById('cartOverlay').classList.add('hidden');
        }

        function addToCart(menu) {
            let existingItem = cart.find(item => item.id === menu.id);
            if (existingItem) {
                existingItem.qty += 1;
            } else {
                cart.push({ id: menu.id, name: menu.name, price: menu.price, qty: 1 });
            }
            saveCart();
            openCart();
        }

        function updateQty(id, change) {
            let item = cart.find(item => item.id === id);
            if (item) {
                item.qty += change;
                if (item.qty <= 0) {
                    cart = cart.filter(i => i.id !== id);
                }
                saveCart();
            }
        }

        function saveCart() {
            localStorage.setItem('kafe_cart', JSON.stringify(cart));
            renderCart();
        }

        function renderCart() {
            let cartList = document.getElementById('cart_items_list');
            let totalDisplay = document.getElementById('cart_total_display');
            let cartDataInput = document.getElementById('cart_data_input');
            let cartBadge = document.getElementById('cart_badge');
            
            if(!cartList) return;

            cartList.innerHTML = '';
            let total = 0;
            let totalItemsCount = 0;

            if (cart.length === 0) {
                cartList.innerHTML = '<div class="text-center text-gray-500 mt-10"><svg class="w-12 h-12 mx-auto mb-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg><p>Keranjang masih kosong</p></div>';
                if(cartBadge) cartBadge.classList.add('hidden');
            } else {
                cart.forEach(item => {
                    total += item.price * item.qty;
                    totalItemsCount += item.qty;
                    
                    cartList.innerHTML += `
                        <div class="flex justify-between items-center bg-darkBg p-3 rounded-lg border border-borderDark">
                            <div class="flex-1">
                                <h4 class="text-white text-sm font-bold truncate max-w-[150px]">${item.name}</h4>
                                <p class="text-primary text-xs font-semibold">Rp ${item.price.toLocaleString('id-ID')}</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <button type="button" onclick="updateQty(${item.id}, -1)" class="bg-cardBg hover:bg-gray-600 text-white w-6 h-6 rounded flex items-center justify-center transition">-</button>
                                <span class="text-white text-sm font-bold w-4 text-center">${item.qty}</span>
                                <button type="button" onclick="updateQty(${item.id}, 1)" class="bg-cardBg hover:bg-gray-600 text-white w-6 h-6 rounded flex items-center justify-center transition">+</button>
                            </div>
                        </div>
                    `;
                });
                
                if(cartBadge) {
                    cartBadge.innerText = totalItemsCount;
                    cartBadge.classList.remove('hidden');
                }
            }

            totalDisplay.innerText = 'Rp ' + total.toLocaleString('id-ID');
            cartDataInput.value = JSON.stringify(cart);
        }

        document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
            if(cart.length === 0) {
                e.preventDefault();
                window.cafeAlert({ title: 'Keranjang Kosong', message: 'Tambahkan menu ke keranjang terlebih dahulu sebelum checkout.' });
            }
        });

        document.addEventListener('DOMContentLoaded', renderCart);
    </script>
</body>
</html>
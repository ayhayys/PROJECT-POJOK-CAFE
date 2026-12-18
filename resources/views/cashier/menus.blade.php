@extends('layouts.cashier')

@section('content')
@php $soldOutCount = $menus->filter->isSoldOutToday()->count(); @endphp

<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h2 class="text-3xl font-bold text-white border-l-4 border-primary pl-4">Ketersediaan Menu</h2>
        <p class="text-sm text-gray-400 mt-2 pl-5">
            Tandai menu yang sudah habis hari ini ({{ now(\App\Http\Controllers\Controller::TIMEZONE)->translatedFormat('d M Y') }}).
            Status sold out otomatis berakhir besok.
        </p>
    </div>
    <span class="bg-cardBg border border-borderDark px-4 py-2 rounded-lg text-sm text-gray-300 shadow-lg">
        Sold out hari ini: <span class="font-bold {{ $soldOutCount ? 'text-red-400' : 'text-green-400' }}">{{ $soldOutCount }}</span> / {{ $menus->count() }} menu
    </span>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
    @forelse($menus as $menu)
        @php $soldOut = $menu->isSoldOutToday(); @endphp
        <div class="bg-cardBg border rounded-xl overflow-hidden shadow-lg flex flex-col {{ $soldOut ? 'border-red-500/60' : 'border-borderDark' }}">
            <div class="relative">
                <img src="{{ $menu->image ? asset($menu->image) : 'https://via.placeholder.com/300x200?text=No+Image' }}" alt="{{ $menu->name }}"
                     class="w-full h-36 object-cover {{ $soldOut ? 'grayscale opacity-60' : '' }}">
                @if($soldOut)
                    <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded uppercase tracking-wide">Sold Out</span>
                @else
                    <span class="absolute top-3 left-3 bg-green-600 text-white text-xs font-bold px-2 py-1 rounded uppercase tracking-wide">Tersedia</span>
                @endif
            </div>

            <div class="p-4 flex-1 flex flex-col">
                <p class="text-xs text-primary font-bold">{{ $menu->category->name ?? '-' }}</p>
                <h3 class="text-white font-semibold mt-1">{{ $menu->name }}</h3>
                <p class="text-sm text-gray-400 mt-1">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>

                <form action="{{ route('cashier.menus.soldOut', $menu->id) }}" method="POST" class="mt-auto pt-4"
                      data-confirm="{{ $soldOut ? 'Tandai ' . $menu->name . ' tersedia lagi untuk hari ini?' : 'Tandai ' . $menu->name . ' sold out untuk hari ini? Customer tidak bisa memesannya sampai besok.' }}"
                      data-confirm-title="{{ $soldOut ? 'Tersedia Lagi' : 'Tandai Sold Out' }}"
                      data-confirm-ok="{{ $soldOut ? 'Ya, Tersedia' : 'Ya, Sold Out' }}"
                      data-confirm-variant="{{ $soldOut ? 'success' : 'danger' }}">
                    @csrf
                    @if($soldOut)
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-2 rounded-lg transition">
                            Tersedia Lagi
                        </button>
                    @else
                        <button type="submit" class="w-full border border-red-500 text-red-400 hover:bg-red-600 hover:text-white text-sm font-bold py-2 rounded-lg transition">
                            Tandai Sold Out
                        </button>
                    @endif
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-cardBg border border-borderDark rounded-xl p-8 text-center text-gray-400">
            Belum ada menu aktif.
        </div>
    @endforelse
</div>
@endsection

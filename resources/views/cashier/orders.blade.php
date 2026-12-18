@extends('layouts.cashier')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <h2 class="text-3xl font-bold text-white border-l-4 border-primary pl-4">Pesanan Masuk</h2>
    
    <form action="{{ route('cashier.orders') }}" method="GET" class="flex items-center space-x-3 bg-cardBg border border-borderDark px-4 py-2 rounded-lg shadow-lg">
        <label for="filter" class="text-sm text-gray-400 font-medium">Urutkan:</label>
        <select name="filter" id="filter" onchange="this.form.submit()" class="bg-darkBg border-none text-white focus:ring-0 focus:outline-none text-sm cursor-pointer appearance-none pl-2 pr-6 py-1 rounded">
            <option value="default" {{ $filter == 'default' ? 'selected' : '' }}>Prioritas Pembayaran</option>
            <option value="tanggal_pesanan" {{ $filter == 'tanggal_pesanan' ? 'selected' : '' }}>Tanggal Pesanan (Terlama)</option>
            <option value="tanggal_dihidangkan" {{ $filter == 'tanggal_dihidangkan' ? 'selected' : '' }}>Tanggal Dihidangkan (Terdekat)</option>
        </select>
    </form>
</div>

<div class="space-y-6">
    @forelse($orders as $order)
    <div class="bg-cardBg border border-borderDark rounded-xl p-6 shadow-lg flex flex-col md:flex-row justify-between gap-6">
        
        <div class="flex-1 space-y-3">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                <h3 class="text-xl font-bold text-white">{{ $order->order_number }}</h3>
                @if($order->payment_status == 'paid')
                    <span class="bg-green-500 bg-opacity-20 text-green-500 text-xs font-bold px-2 py-1 rounded uppercase border border-green-500">LUNAS</span>
                @elseif($order->payment_status == 'awaiting_verification')
                    <span class="bg-blue-500 bg-opacity-20 text-blue-400 text-xs font-bold px-2 py-1 rounded uppercase border border-blue-500">PERLU VERIFIKASI</span>
                @else
                    <span class="bg-red-500 bg-opacity-20 text-red-500 text-xs font-bold px-2 py-1 rounded uppercase border border-red-500">BELUM BAYAR</span>
                @endif
                <span class="bg-gray-600 bg-opacity-50 text-gray-300 text-xs font-bold px-2 py-1 rounded uppercase">{{ $order->payment_method === 'transfer' ? 'QRIS / Transfer' : $order->payment_method }}</span>
            </div>

            @if($order->payment_method === 'transfer' && $order->payment_proof)
                <div class="flex items-center gap-4 rounded-lg border border-blue-500/30 bg-blue-500/5 p-3">
                    <a href="{{ route('payment.proof.show', $order) }}" target="_blank" class="shrink-0">
                        <img src="{{ route('payment.proof.show', $order) }}" alt="Bukti bayar {{ $order->order_number }}" class="h-20 w-20 rounded object-cover border border-borderDark hover:opacity-80 transition">
                    </a>
                    <div class="text-sm">
                        <p class="text-white font-semibold">Bukti bayar</p>
                        <p class="text-gray-400 text-xs">Dikirim {{ $order->payment_proof_uploaded_at?->copy()->setTimezone(\App\Http\Controllers\Controller::TIMEZONE)->format('d M Y, H:i') }} WIB</p>
                        <a href="{{ route('payment.proof.show', $order) }}" target="_blank" class="text-xs text-primary hover:underline">Buka ukuran penuh</a>
                        <p class="text-xs text-yellow-500 mt-1">Cocokkan dengan mutasi rekening / aplikasi QRIS sebelum konfirmasi.</p>
                    </div>
                </div>
            @elseif($order->isAwaitingTransferPayment())
                <p class="text-xs text-gray-400">Menunggu customer mengunggah bukti bayar (batas {{ $order->payment_due_at?->copy()->setTimezone(\App\Http\Controllers\Controller::TIMEZONE)->format('d M Y, H:i') }} WIB).</p>
            @endif
            
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <p class="text-gray-400">Customer</p>
                    <p class="font-semibold text-white">{{ $order->user->name ?? 'Guest' }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Tgl Dihidangkan</p>
                    <p class="font-semibold text-primary">{{ \Carbon\Carbon::parse($order->serve_date)->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Reservasi Terhubung</p>
                    <p class="font-semibold text-white">{{ $order->reservation->booking_code ?? 'Tidak ada' }}</p>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-borderDark">
                <p class="text-xs text-gray-400 mb-2">Rincian Menu (Dibuat: {{ $order->created_at->copy()->setTimezone(\App\Http\Controllers\Controller::TIMEZONE)->format('d M Y, H:i') }} WIB):</p>
                <div class="space-y-1">
                    @foreach($order->orderItems as $item)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-300">- {{ $item->menu->name ?? 'Menu Dihapus' }} <span class="text-gray-500 font-bold ml-1">x{{ $item->quantity }}</span></span>
                        <span class="text-gray-400">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="w-full md:w-64 bg-darkBg rounded-lg p-4 border border-borderDark flex flex-col justify-between">
            <div>
                <p class="text-gray-400 text-sm mb-1">Total Tagihan:</p>
                <h4 class="text-2xl font-bold text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</h4>
            </div>
            
            <div class="mt-4">
                <p class="text-gray-400 text-xs mb-1">Status Pesanan:</p>
                <form action="{{ route('cashier.orders.updateStatus', $order->id) }}" method="POST">
                    @csrf
                    <select name="status" onchange="this.form.submit()" class="w-full bg-cardBg border border-borderDark rounded px-3 py-2 text-sm font-bold uppercase focus:outline-none focus:border-primary cursor-pointer
                        {{ $order->status == 'pending' ? 'text-yellow-500' : '' }}
                        {{ $order->status == 'preparing' ? 'text-blue-500' : '' }}
                        {{ $order->status == 'ready' ? 'text-indigo-500' : '' }}
                        {{ $order->status == 'completed' ? 'text-green-500' : '' }}
                        {{ $order->status == 'cancelled' ? 'text-red-500' : '' }}">
                        <option value="pending" class="text-yellow-500" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="preparing" class="text-blue-500" {{ $order->status == 'preparing' ? 'selected' : '' }}>Preparing</option>
                        <option value="ready" class="text-indigo-500" {{ $order->status == 'ready' ? 'selected' : '' }}>Ready</option>
                        <option value="completed" class="text-green-500" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" class="text-red-500" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </form>
            </div>
            
            <div class="mt-4">
                @if($order->payment_status !== 'paid')
                <form action="{{ route('cashier.orders.pay', $order->id) }}" method="POST"
                      data-confirm="Pesanan {{ $order->order_number }} (Rp {{ number_format($order->total, 0, ',', '.') }}) sudah dibayar lunas?{{ $order->payment_method === 'transfer' ? ' Pastikan dana sudah masuk ke rekening/QRIS kafe.' : '' }}"
                      data-confirm-title="Konfirmasi Pembayaran" data-confirm-ok="Ya, Lunas" data-confirm-variant="success">
                    @csrf
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition shadow flex justify-center items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Konfirmasi Pembayaran
                    </button>
                </form>
                @if($order->payment_status === 'awaiting_verification')
                <form action="{{ route('cashier.orders.rejectProof', $order->id) }}" method="POST" class="mt-2" x-data="{ open: false }">
                    @csrf
                    <button type="button" x-show="!open" @click="open = true" class="w-full text-xs text-red-400 hover:text-red-300 font-semibold py-1 transition">
                        Tolak Bukti Bayar
                    </button>
                    <div x-show="open" x-cloak class="space-y-2">
                        <input type="text" name="payment_rejection_note" required maxlength="255" placeholder="Alasan, mis. nominal kurang"
                               class="w-full bg-cardBg border border-borderDark rounded px-3 py-2 text-sm text-white focus:outline-none focus:border-red-500">
                        <div class="flex gap-2">
                            <button type="button" @click="open = false" class="flex-1 text-xs text-gray-400 hover:text-white py-2">Batal</button>
                            <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 rounded">Tolak</button>
                        </div>
                    </div>
                </form>
                @endif
                @else
                <button disabled class="w-full bg-gray-600 text-gray-400 font-bold py-3 px-4 rounded-lg cursor-not-allowed flex justify-center items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Sudah Dibayar
                </button>
                <form action="{{ route('cashier.orders.unpay', $order->id) }}" method="POST" class="mt-2"
                      data-confirm="Batalkan konfirmasi pembayaran pesanan {{ $order->order_number }}? Status pembayaran akan kembali menjadi {{ $order->payment_method === 'transfer' && $order->payment_proof ? 'Perlu Verifikasi' : 'Belum Bayar' }}."
                      data-confirm-title="Batalkan Pembayaran" data-confirm-ok="Ya, Batalkan" data-confirm-variant="danger">
                    @csrf
                    <button type="submit" class="w-full text-xs text-red-400 hover:text-red-300 font-semibold py-1 transition">
                        Batalkan Pembayaran
                    </button>
                </form>
                @endif
            </div>
        </div>
        
    </div>
    @empty
    <div class="bg-cardBg border border-borderDark rounded-xl p-8 text-center">
        <p class="text-gray-400">Belum ada pesanan masuk saat ini.</p>
    </div>
    @endforelse
</div>
@endsection
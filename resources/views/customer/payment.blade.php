@extends('layouts.customer')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <a href="{{ route('history') }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-primary transition mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Kembali ke Riwayat
    </a>

    <h2 class="text-3xl font-bold text-white border-l-4 border-primary pl-4 mb-2">Pembayaran</h2>
    <p class="text-gray-400 pl-5 mb-8">Pesanan <span class="font-semibold text-white">{{ $order->order_number }}</span></p>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        <div class="lg:col-span-3 space-y-6">

            @if($order->payment_status === 'paid')
                <div class="bg-green-500/10 border border-green-500/50 rounded-xl p-6">
                    <p class="text-green-400 font-bold text-lg">Pembayaran Lunas</p>
                    <p class="text-sm text-gray-300 mt-1">Terima kasih. Pembayaranmu sudah dikonfirmasi kasir.</p>
                </div>
            @elseif($order->payment_status === 'awaiting_verification')
                <div class="bg-blue-500/10 border border-blue-500/50 rounded-xl p-6">
                    <p class="text-blue-400 font-bold text-lg">Menunggu Verifikasi Kasir</p>
                    <p class="text-sm text-gray-300 mt-1">
                        Bukti bayar dikirim {{ $order->payment_proof_uploaded_at?->copy()->setTimezone(\App\Http\Controllers\Controller::TIMEZONE)->format('d M Y, H:i') }} WIB.
                        Kasir akan mencocokkan dengan mutasi rekening.
                    </p>
                    <a href="{{ route('payment.proof.show', $order) }}" target="_blank" class="inline-block mt-3 text-sm text-primary hover:underline">Lihat bukti yang dikirim</a>
                </div>
            @elseif($order->status === 'cancelled')
                <div class="bg-red-500/10 border border-red-500/50 rounded-xl p-6">
                    <p class="text-red-400 font-bold text-lg">Pesanan Dibatalkan</p>
                    <p class="text-sm text-gray-300 mt-1">Pesanan ini dibatalkan{{ $order->payment_due_at?->isPast() ? ' karena melewati batas waktu pembayaran' : '' }}. Silakan buat pesanan baru dari halaman menu.</p>
                </div>
            @else
                <div class="bg-cardBg border border-borderDark rounded-xl p-6"
                     x-data="{
                        due: {{ $order->payment_due_at ? $order->payment_due_at->getTimestampMs() : 'null' }},
                        left: 0,
                        tick() { this.left = this.due ? Math.max(0, Math.floor((this.due - Date.now()) / 1000)) : 0 },
                        get text() { const m = Math.floor(this.left / 60), s = this.left % 60; return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0'); }
                     }"
                     x-init="tick(); setInterval(() => tick(), 1000)">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-sm text-gray-400">Selesaikan pembayaran sebelum</p>
                            <p class="text-white font-semibold">{{ $order->payment_due_at?->copy()->setTimezone(\App\Http\Controllers\Controller::TIMEZONE)->format('d M Y, H:i') }} WIB</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-400">Sisa waktu</p>
                            <p class="text-3xl font-bold tabular-nums" :class="left < 300 ? 'text-red-400' : 'text-primary'" x-text="text"></p>
                        </div>
                    </div>
                    <p x-show="due && left === 0" x-cloak class="mt-3 text-sm text-red-400">Waktu pembayaran habis. Muat ulang halaman untuk melihat status pesanan.</p>
                </div>

                @if($order->payment_rejection_note)
                    <div class="bg-red-500/10 border border-red-500/50 rounded-xl p-4">
                        <p class="text-red-400 font-semibold">Bukti bayar sebelumnya ditolak kasir</p>
                        <p class="text-sm text-gray-300 mt-1">Alasan: {{ $order->payment_rejection_note }}</p>
                        <p class="text-sm text-gray-400 mt-1">Silakan unggah bukti bayar yang benar.</p>
                    </div>
                @endif

                <div class="bg-cardBg border border-borderDark rounded-xl p-6">
                    <h3 class="text-lg font-bold text-white mb-1">1. Bayar dengan QRIS</h3>
                    <p class="text-sm text-gray-400 mb-4">Scan dengan aplikasi e-wallet atau m-banking apa pun (GoPay, OVO, DANA, ShopeePay, BCA, dan lainnya).</p>
                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        <img src="{{ $qrisUrl }}" alt="QRIS Pojok Cafe" class="w-56 rounded-xl bg-white p-2 shadow-lg">
                        <div class="text-sm text-gray-300 space-y-2">
                            <p>Pastikan nominal yang dibayar <span class="font-semibold text-white">sama persis</span> dengan total tagihan.</p>
                            <a href="{{ $qrisUrl }}" download class="inline-flex items-center gap-2 rounded-lg border border-white/20 px-4 py-2 text-white hover:border-primary hover:text-primary transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"></path></svg>
                                Unduh QRIS
                            </a>
                            <p class="text-xs text-gray-500">Membayar dari HP yang sama? Unduh gambar QRIS, lalu pilih "scan dari galeri" di aplikasi pembayaranmu.</p>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-borderDark pt-4" x-data="{ copied: '' }">
                        <p class="text-sm text-gray-400 mb-2">Atau transfer bank:</p>
                        <div class="flex flex-wrap items-center gap-3 text-sm">
                            <span class="text-white font-semibold">{{ $bank['name'] }}</span>
                            <span class="font-mono text-white text-base tracking-wide">{{ $bank['number'] }}</span>
                            <button type="button" @click="navigator.clipboard.writeText(@js($bank['number'])); copied = 'rek'; setTimeout(() => copied = '', 1500)"
                                    class="text-xs text-primary hover:underline" x-text="copied === 'rek' ? 'Tersalin' : 'Salin'"></button>
                        </div>
                        <p class="text-sm text-gray-400 mt-1">a.n. {{ $bank['holder'] }}</p>
                    </div>
                </div>

                <div class="bg-cardBg border border-borderDark rounded-xl p-6">
                    <h3 class="text-lg font-bold text-white mb-1">2. Unggah Bukti Bayar</h3>
                    <p class="text-sm text-gray-400 mb-4">Screenshot atau foto bukti transfer yang menampilkan nominal dan waktu transaksi. JPG/PNG, maksimal 2 MB.</p>

                    <form action="{{ route('payment.proof.upload', $order) }}" method="POST" enctype="multipart/form-data"
                          x-data="{ preview: null }" class="space-y-4">
                        @csrf
                        <input type="file" name="payment_proof" accept="image/jpeg,image/png" required
                               @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                               class="w-full bg-darkBg border border-borderDark rounded-lg px-4 py-2 text-white text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-primary file:text-white hover:file:bg-orange-600">
                        <img x-show="preview" x-cloak :src="preview" alt="Pratinjau bukti bayar" class="max-h-64 rounded-lg border border-borderDark">
                        <button type="submit" class="w-full bg-primary hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition">
                            Kirim Bukti Bayar
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="lg:col-span-2">
            <div class="bg-cardBg border border-borderDark rounded-xl p-6 lg:sticky lg:top-28" x-data="{ copied: false }">
                <h3 class="text-lg font-bold text-white mb-4">Ringkasan Pesanan</h3>
                <div class="space-y-2 text-sm">
                    @foreach($order->orderItems as $item)
                        <div class="flex justify-between gap-3">
                            <span class="text-gray-300">{{ $item->menu->name ?? 'Menu' }} <span class="text-gray-500">x{{ $item->quantity }}</span></span>
                            <span class="text-gray-300 whitespace-nowrap">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="border-t border-borderDark mt-4 pt-4">
                    <p class="text-sm text-gray-400">Total Tagihan</p>
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-3xl font-bold text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                        @if($order->isAwaitingTransferPayment())
                            <button type="button" @click="navigator.clipboard.writeText('{{ (int) $order->total }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                    class="text-xs text-primary hover:underline" x-text="copied ? 'Tersalin' : 'Salin nominal'"></button>
                        @endif
                    </div>
                </div>
                <div class="border-t border-borderDark mt-4 pt-4 text-sm text-gray-400 space-y-1">
                    <p>Tanggal dihidangkan: <span class="text-white">{{ \Carbon\Carbon::parse($order->serve_date)->format('d M Y') }}</span></p>
                    <p>Metode: <span class="text-white">QRIS / Transfer</span></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

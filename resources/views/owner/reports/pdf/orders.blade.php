@extends('owner.reports.pdf.layout')

@section('title', 'Laporan Pemesanan')

@section('content')
<table class="summary">
    <tr>
        <td style="width: 33.33%;">
            <div class="card">
                <div class="label">Total Pendapatan</div>
                <div class="value money">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
        </td>
        <td style="width: 33.33%;">
            <div class="card">
                <div class="label">Jumlah Transaksi</div>
                <div class="value">{{ $totalOrders }}</div>
            </div>
        </td>
        <td style="width: 33.33%;">
            <div class="card">
                <div class="label">Rata-rata Nilai Pesanan</div>
                <div class="value">Rp {{ number_format($avgOrderValue, 0, ',', '.') }}</div>
            </div>
        </td>
    </tr>
</table>

<h3>Rincian Transaksi</h3>
<table class="data">
    <thead>
        <tr>
            <th class="center" style="width: 5%;">No</th>
            <th style="width: 22%;">No. Pesanan</th>
            <th style="width: 14%;">Waktu (WIB)</th>
            <th style="width: 14%;">Customer</th>
            <th style="width: 24%;">Rincian Item</th>
            <th style="width: 9%;">Bayar</th>
            <th class="right" style="width: 12%;">Total</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
            <tr class="{{ $loop->even ? 'even' : '' }}">
                <td class="center">{{ $loop->iteration }}</td>
                <td>
                    <strong class="nowrap">{{ $order->order_number }}</strong><br>
                    <span class="muted">Untuk: {{ \Carbon\Carbon::parse($order->serve_date)->format('d M Y') }}</span>
                </td>
                <td>{{ $order->created_at->copy()->setTimezone(\App\Http\Controllers\Controller::TIMEZONE)->format('d M Y') }}<br>
                    <span class="muted">{{ $order->created_at->copy()->setTimezone(\App\Http\Controllers\Controller::TIMEZONE)->format('H:i') }}</span></td>
                <td>{{ $order->user->name ?? 'Guest' }}</td>
                <td>
                    @foreach($order->orderItems as $item)
                        {{ $item->menu->name ?? 'Menu Dihapus' }} &times;{{ $item->quantity }}@if(!$loop->last)<br>@endif
                    @endforeach
                </td>
                <td>{{ $order->payment_method === 'transfer' ? 'Transfer' : 'Cash' }}</td>
                <td class="right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">Tidak ada transaksi pada periode ini.</td></tr>
        @endforelse
    </tbody>
    @if($orders->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="6" class="right">TOTAL PENDAPATAN</td>
                <td class="right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    @endif
</table>

<p class="note">Catatan: laporan ini hanya menghitung pesanan yang sudah <strong>Lunas</strong> dan tidak dibatalkan, berdasarkan waktu pesanan dibuat.</p>
@endsection

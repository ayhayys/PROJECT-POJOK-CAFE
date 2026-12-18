@extends('owner.reports.pdf.layout')

@section('title', 'Laporan Reservasi')

@section('content')
<table class="summary">
    <tr>
        <td style="width: 25%;">
            <div class="card">
                <div class="label">Total Reservasi</div>
                <div class="value">{{ $totalReservations }}</div>
            </div>
        </td>
        <td style="width: 25%;">
            <div class="card">
                <div class="label">Total Tamu</div>
                <div class="value">{{ $totalPax }} Orang</div>
            </div>
        </td>
        <td style="width: 25%;">
            <div class="card">
                <div class="label">Reservasi Selesai</div>
                <div class="value">{{ $completedReservations }}</div>
            </div>
        </td>
        <td style="width: 25%;">
            <div class="card">
                <div class="label">Tingkat Batal</div>
                <div class="value">{{ number_format($noShowRate, 1, ',', '.') }}%</div>
            </div>
        </td>
    </tr>
</table>

<h3>Rincian Reservasi</h3>
<table class="data">
    <thead>
        <tr>
            <th class="center" style="width: 4%;">No</th>
            <th style="width: 15%;">Kode Booking</th>
            <th style="width: 15%;">Customer</th>
            <th style="width: 7%;">Meja</th>
            <th style="width: 15%;">Jadwal Kedatangan</th>
            <th class="center" style="width: 7%;">Tamu</th>
            <th style="width: 10%;">Status</th>
            <th style="width: 27%;">Catatan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($reservations as $res)
            <tr class="{{ $loop->even ? 'even' : '' }}">
                <td class="center">{{ $loop->iteration }}</td>
                <td><strong>{{ $res->booking_code }}</strong></td>
                <td>
                    {{ $res->user->name ?? 'Guest' }}<br>
                    <span class="muted">{{ $res->user->phone ?? '-' }}</span>
                </td>
                <td>{{ $res->table->table_number ?? '-' }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($res->date)->format('d M Y') }}<br>
                    <span class="muted">{{ \Carbon\Carbon::parse($res->time)->format('H:i') }} WIB</span>
                </td>
                <td class="center">{{ $res->pax }} Org</td>
                <td>
                    <span class="badge badge-{{ $res->status }}">{{ \App\Http\Controllers\OwnerController::RESERVATION_STATUS_LABELS[$res->status] ?? ucfirst($res->status) }}</span>
                </td>
                <td>{{ $res->notes ?: '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty">Tidak ada reservasi pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>

<p class="note">Catatan: laporan ini dihitung berdasarkan <strong>tanggal kedatangan</strong> reservasi. Tingkat Batal = jumlah reservasi berstatus Batal dibagi total reservasi.</p>
@endsection

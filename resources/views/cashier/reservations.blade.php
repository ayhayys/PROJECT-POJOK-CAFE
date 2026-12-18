@extends('layouts.cashier')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-white border-l-4 border-primary pl-4">Daftar Reservasi Meja</h2>
</div>

<div class="md:hidden space-y-4">
    @forelse($reservations as $res)
    <div class="bg-cardBg border border-borderDark rounded-xl p-4 shadow-lg">
        <div class="flex justify-between items-start gap-3 mb-3">
            <p class="font-bold text-white break-all">{{ $res->booking_code }}</p>
            @include('cashier.partials.reservation-status-form')
        </div>
        <div class="grid grid-cols-2 gap-3 text-sm text-gray-400">
            <div>
                <p class="text-xs">Customer</p>
                <p class="text-white font-semibold">{{ $res->user->name ?? 'Guest' }}</p>
                <p class="text-xs">{{ $res->user->phone ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs">Meja</p>
                <p class="font-semibold text-primary">{{ $res->table->table_number ?? 'Belum Pilih' }}</p>
            </div>
            <div>
                <p class="text-xs">Jadwal Kedatangan</p>
                <p class="text-white">{{ \Carbon\Carbon::parse($res->date)->format('d M Y') }}</p>
                <p class="text-xs text-primary">{{ \Carbon\Carbon::parse($res->time)->format('H:i') }} WIB</p>
            </div>
            <div>
                <p class="text-xs">Jumlah Tamu</p>
                <p class="text-white">{{ $res->pax }} Orang</p>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-cardBg border border-borderDark rounded-xl p-8 text-center text-gray-500">
        Belum ada data reservasi pelanggan.
    </div>
    @endforelse
</div>

<div class="hidden md:block bg-cardBg border border-borderDark rounded-xl p-6 shadow-lg overflow-x-auto">
    <table class="w-full text-left text-sm text-gray-400">
        <thead class="text-xs uppercase bg-darkBg text-gray-300">
            <tr>
                <th class="px-4 py-3 rounded-tl-lg">Kode Booking</th>
                <th class="px-4 py-3">Customer</th>
                <th class="px-4 py-3">Meja</th>
                <th class="px-4 py-3">Jadwal Kedatangan</th>
                <th class="px-4 py-3">Jumlah Tamu</th>
                <th class="px-4 py-3 rounded-tr-lg">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservations as $res)
            <tr class="border-b border-borderDark last:border-0 hover:bg-darkBg transition">
                <td class="px-4 py-4 font-bold text-white">{{ $res->booking_code }}</td>
                <td class="px-4 py-4">
                    <p class="text-white font-semibold">{{ $res->user->name ?? 'Guest' }}</p>
                    <p class="text-xs">{{ $res->user->phone ?? '-' }}</p>
                </td>
                <td class="px-4 py-4 font-semibold text-primary">{{ $res->table->table_number ?? 'Belum Pilih' }}</td>
                <td class="px-4 py-4">
                    <p class="text-white">{{ \Carbon\Carbon::parse($res->date)->format('d M Y') }}</p>
                    <p class="text-xs text-primary">{{ \Carbon\Carbon::parse($res->time)->format('H:i') }} WIB</p>
                </td>
                <td class="px-4 py-4">{{ $res->pax }} Orang</td>
                <td class="px-4 py-4">
                    @include('cashier.partials.reservation-status-form')
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data reservasi pelanggan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

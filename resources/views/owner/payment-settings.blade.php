@extends('layouts.owner')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-white border-l-4 border-primary pl-4">Pengaturan Pembayaran</h2>
    <p class="text-sm text-gray-400 mt-2 pl-5">Ditampilkan ke customer yang memilih pembayaran QRIS / Transfer.</p>
</div>

<form action="{{ route('owner.payment-settings.update') }}" method="POST" enctype="multipart/form-data"
      class="grid grid-cols-1 lg:grid-cols-2 gap-8" x-data="{ preview: null }">
    @csrf @method('PUT')

    <div class="bg-cardBg border border-borderDark rounded-xl p-6 shadow-lg">
        <h3 class="text-xl font-bold text-white mb-4">Gambar QRIS</h3>
        <div class="flex flex-col sm:flex-row gap-6 items-start">
            <img :src="preview || @js($qrisUrl)" alt="QRIS saat ini" class="w-48 rounded-xl bg-white p-2">
            <div class="space-y-3 text-sm">
                @if($usingSampleQris)
                    <p class="text-yellow-500 font-semibold">Masih memakai gambar QRIS CONTOH.</p>
                    <p class="text-gray-400">Gambar contoh tidak bisa dipakai membayar. Unggah QRIS asli kafe dari aplikasi merchant (misalnya QRIS dari bank atau e-wallet bisnis).</p>
                @else
                    <p class="text-green-400 font-semibold">Memakai QRIS milik kafe.</p>
                @endif
                <label class="block text-gray-400">Ganti gambar QRIS (JPG/PNG, maks 2 MB)</label>
                <input type="file" name="qris_image" accept="image/jpeg,image/png"
                       @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                       class="w-full bg-darkBg border border-borderDark rounded-lg px-3 py-2 text-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-primary file:text-white hover:file:bg-orange-600">
            </div>
        </div>
    </div>

    <div class="bg-cardBg border border-borderDark rounded-xl p-6 shadow-lg space-y-4">
        <h3 class="text-xl font-bold text-white">Rekening Bank Cadangan</h3>
        <div>
            <label class="block text-sm text-gray-400 mb-2">Nama Bank</label>
            <input type="text" name="bank_name" value="{{ old('bank_name', $bankName) }}" required maxlength="50"
                   class="w-full bg-darkBg border border-borderDark rounded-lg px-4 py-2 text-white focus:border-primary focus:outline-none">
        </div>
        <div>
            <label class="block text-sm text-gray-400 mb-2">Nomor Rekening</label>
            <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $bankAccountNumber) }}" required maxlength="30"
                   class="w-full bg-darkBg border border-borderDark rounded-lg px-4 py-2 text-white font-mono focus:border-primary focus:outline-none">
        </div>
        <div>
            <label class="block text-sm text-gray-400 mb-2">Atas Nama</label>
            <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $bankAccountName) }}" required maxlength="100"
                   class="w-full bg-darkBg border border-borderDark rounded-lg px-4 py-2 text-white focus:border-primary focus:outline-none">
        </div>

        <h3 class="text-xl font-bold text-white pt-2">Batas Waktu Pembayaran</h3>
        <div>
            <label class="block text-sm text-gray-400 mb-2">Menit (5 sampai 1440)</label>
            <input type="number" name="payment_timeout_minutes" value="{{ old('payment_timeout_minutes', $timeout) }}" required min="5" max="1440"
                   class="w-40 bg-darkBg border border-borderDark rounded-lg px-4 py-2 text-white focus:border-primary focus:outline-none">
            <p class="text-xs text-gray-500 mt-1">Pesanan QRIS/transfer yang belum mengunggah bukti bayar sampai batas ini otomatis dibatalkan. Berlaku untuk pesanan baru.</p>
        </div>

        <button type="submit" class="w-full bg-primary hover:bg-orange-600 text-white font-bold py-2.5 rounded-lg transition">Simpan Pengaturan</button>
    </div>
</form>
@endsection

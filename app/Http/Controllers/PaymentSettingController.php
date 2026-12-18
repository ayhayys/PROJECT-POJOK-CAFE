<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentSettingController extends Controller
{
    public function edit()
    {
        return view('owner.payment-settings', [
            'qrisUrl' => Setting::qrisImageUrl(),
            'usingSampleQris' => Setting::get('qris_image') === null,
            'bankName' => Setting::get('bank_name'),
            'bankAccountNumber' => Setting::get('bank_account_number'),
            'bankAccountName' => Setting::get('bank_account_name'),
            'timeout' => Setting::paymentTimeoutMinutes(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'qris_image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'bank_name' => 'required|string|max:50',
            'bank_account_number' => 'required|string|max:30',
            'bank_account_name' => 'required|string|max:100',
            'payment_timeout_minutes' => 'required|integer|min:5|max:1440',
        ], [
            'qris_image.image' => 'File QRIS harus berupa gambar.',
            'qris_image.mimes' => 'Gambar QRIS harus berformat JPG atau PNG.',
            'qris_image.max' => 'Ukuran gambar QRIS maksimal 2 MB.',
            'bank_name.required' => 'Nama bank wajib diisi.',
            'bank_account_number.required' => 'Nomor rekening wajib diisi.',
            'bank_account_name.required' => 'Nama pemilik rekening wajib diisi.',
            'payment_timeout_minutes.min' => 'Batas waktu pembayaran minimal 5 menit.',
            'payment_timeout_minutes.max' => 'Batas waktu pembayaran maksimal 1440 menit (24 jam).',
        ]);

        if ($request->hasFile('qris_image')) {
            $old = Setting::get('qris_image');
            if ($old && str_starts_with($old, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $old));
            }
            Setting::put('qris_image', '/storage/' . $request->file('qris_image')->store('payment', 'public'));
        }

        foreach (['bank_name', 'bank_account_number', 'bank_account_name', 'payment_timeout_minutes'] as $key) {
            Setting::put($key, (string) $request->input($key));
        }

        return back()->with('success', 'Pengaturan pembayaran disimpan.');
    }
}

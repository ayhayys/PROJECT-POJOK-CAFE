<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use App\Models\Reservation;

class CashierController extends Controller
{
    public function orders(Request $request)
    {
        $filter = $request->get('filter', 'default');

        Order::cancelExpiredUnpaid();
        Order::promoteDueToPreparing();

        $query = Order::with(['user', 'orderItems.menu', 'reservation']);
        
        if ($filter == 'tanggal_pesanan') {
            $query->orderBy('created_at', 'asc');
        } elseif ($filter == 'tanggal_dihidangkan') {
            $today = now(self::TIMEZONE)->toDateString();
            $query->orderByRaw('serve_date < ?', [$today])
                  ->orderByRaw('ABS(DATEDIFF(serve_date, ?))', [$today]);
        } else {
            $query->orderByRaw("FIELD(payment_status, 'awaiting_verification', 'unpaid', 'paid')")
                  ->latest();
        }
            
        $orders = $query->get();
            
        return view('cashier.orders', compact('orders', 'filter'));
    }

    public function confirmPayment($id)
    {
        $order = Order::findOrFail($id);
        
        $order->update([
            'payment_status' => 'paid'
        ]);
        $order->forceFill(['payment_rejection_note' => null])->save();

        return back()->with('success', 'Pembayaran pesanan ' . $order->order_number . ' berhasil dikonfirmasi.');
    }

    public function cancelPayment($id)
    {
        $order = Order::findOrFail($id);

        if ($order->payment_method === 'transfer' && $order->payment_proof) {
            $order->update(['payment_status' => 'awaiting_verification']);

            return back()->with('success', 'Konfirmasi pembayaran pesanan ' . $order->order_number . ' dibatalkan. Status kembali menjadi PERLU VERIFIKASI.');
        }

        $order->update([
            'payment_status' => 'unpaid'
        ]);

        if ($order->payment_method === 'transfer') {
            $order->forceFill(['payment_due_at' => now()->addMinutes(Setting::paymentTimeoutMinutes())])->save();
        }

        return back()->with('success', 'Konfirmasi pembayaran pesanan ' . $order->order_number . ' dibatalkan. Status kembali menjadi BELUM BAYAR.');
    }

    public function rejectPaymentProof(Request $request, $id)
    {
        $request->validate([
            'payment_rejection_note' => 'required|string|max:255',
        ], [
            'payment_rejection_note.required' => 'Isi alasan penolakan bukti bayar.',
            'payment_rejection_note.max' => 'Alasan penolakan maksimal 255 karakter.',
        ]);

        $order = Order::findOrFail($id);

        if ($order->payment_status !== 'awaiting_verification') {
            return back()->withErrors(['payment' => 'Pesanan ' . $order->order_number . ' tidak sedang menunggu verifikasi.']);
        }

        if ($order->payment_proof) {
            Storage::disk('local')->delete($order->payment_proof);
        }

        $order->forceFill([
            'payment_status' => 'unpaid',
            'payment_proof' => null,
            'payment_proof_uploaded_at' => null,
            'payment_rejection_note' => $request->payment_rejection_note,
            'payment_due_at' => now()->addMinutes(Setting::paymentTimeoutMinutes()),
        ])->save();

        return back()->with('success', 'Bukti bayar pesanan ' . $order->order_number . ' ditolak. Customer diminta mengunggah bukti baru.');
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,ready,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status pesanan ' . $order->order_number . ' berhasil diperbarui menjadi ' . strtoupper($request->status) . '.');
    }

    public function reservations()
    {
        $reservations = Reservation::with(['user', 'table'])
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();
            
        return view('cashier.reservations', compact('reservations'));
    }

    public function updateReservationStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled'
        ]);

        $reservation = Reservation::findOrFail($id);
        $reservation->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status reservasi untuk ' . ($reservation->user->name ?? 'Guest') . ' berhasil diperbarui menjadi ' . strtoupper($request->status) . '.');
    }

    public function menus()
    {
        $menus = Menu::with('category')
            ->where('is_active', true)
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        return view('cashier.menus', compact('menus'));
    }

    public function toggleSoldOut($id)
    {
        $menu = Menu::where('is_active', true)->findOrFail($id);

        if ($menu->isSoldOutToday()) {
            $menu->forceFill(['sold_out_date' => null])->save();

            return back()->with('success', 'Menu "' . $menu->name . '" tersedia lagi untuk hari ini.');
        }

        $menu->forceFill(['sold_out_date' => now(self::TIMEZONE)->toDateString()])->save();

        return back()->with('success', 'Menu "' . $menu->name . '" ditandai SOLD OUT untuk hari ini. Customer tidak bisa memesannya untuk hari ini.');
    }
}
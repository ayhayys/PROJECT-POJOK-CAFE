<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Table;
use App\Models\Reservation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index()
    {
        $popularMenus = Menu::with('category')->popular()->take(Menu::MAX_POPULAR)->get();

        if ($popularMenus->isEmpty()) {
            $popularMenus = Menu::with('category')->where('is_active', true)->take(Menu::MAX_POPULAR)->get();
        }
        return view('customer.home', compact('popularMenus'));
    }

    public function menu(Request $request)
    {
        $categories = Category::all();
        $menus = Menu::with('category')->where('is_active', true)->get();
        return view('customer.menu', compact('menus', 'categories'));
    }

    public function reservation(Request $request)
    {
        $date = $request->get('date', now(self::TIMEZONE)->addDay()->toDateString());
        $time = $request->get('time', '17:00');
        $selectedTableId = $request->get('table_id');

        $reservedTableIds = Reservation::where('date', $date)
            ->where('time', $time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('table_id')
            ->toArray();

        $tables = Table::all();

        return view('customer.reservation', compact('tables', 'reservedTableIds', 'selectedTableId', 'date', 'time'));
    }

    public function storeReservation(Request $request)
    {
        $tomorrow = now(self::TIMEZONE)->addDay()->toDateString();

        $request->validate([
            'date' => 'required|date|after_or_equal:' . $tomorrow,
            'time' => 'required',
            'pax' => 'required|integer|min:1|max:10',
            'table_id' => 'required|exists:tables,id',
        ], [
            'date.after_or_equal' => 'Reservasi minimal H+1 (paling cepat tanggal ' . $tomorrow . ').',
        ]);

        $table = Table::findOrFail($request->table_id);

        if ($request->pax > $table->capacity) {
            return back()->withErrors([
                'pax' => 'Meja ' . $table->table_number . ' hanya muat ' . $table->capacity . ' orang. Silakan pilih meja yang lebih besar atau kurangi jumlah orang.',
            ])->withInput();
        }

        $isReserved = Reservation::where('table_id', $request->table_id)
            ->where('date', $request->date)
            ->where('time', $request->time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($isReserved) {
            return back()->withErrors(['table_id' => 'Meja ini sudah dibooking pada tanggal dan jam tersebut. Silakan pilih meja lain.'])->withInput();
        }

        $bookingCode = 'RES-' . now(self::TIMEZONE)->format('Ymd') . '-' . strtoupper(Str::random(4));

        Reservation::create([
            'booking_code' => $bookingCode,
            'user_id' => auth()->id(),
            'table_id' => $request->table_id,
            'date' => $request->date,
            'time' => $request->time,
            'pax' => $request->pax,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()->route('history')->with('success', 'Reservasi berhasil dibuat! Kode Booking Anda: ' . $bookingCode);
    }

    public function tableLayout(Request $request)
    {
        $date = $request->get('date', now(self::TIMEZONE)->addDay()->toDateString());
        $time = $request->get('time', '17:00');

        $reservedTableIds = Reservation::where('date', $date)
            ->where('time', $time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('table_id')
            ->toArray();

        $tables = Table::all();

        return view('customer.table-layout', compact('tables', 'reservedTableIds', 'date', 'time'));
    }

    public function history()
    {
        Order::cancelExpiredUnpaid();
        Order::promoteDueToPreparing();

        $reservations = Reservation::with(['table', 'orders'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        $orders = Order::with(['orderItems.menu', 'reservation.table'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.history', compact('reservations', 'orders'));
    }

    public function checkout(Request $request)
    {
        $today = now(self::TIMEZONE)->toDateString();

        $request->validate([
            'cart_data' => 'required',
            'serve_date' => 'required|date|after_or_equal:' . $today,
            'payment_method' => 'required|in:cash,transfer',
        ], [
            'cart_data.required' => 'Keranjang pesanan Anda kosong.',
            'serve_date.required' => 'Tanggal dihidangkan wajib diisi.',
            'serve_date.after_or_equal' => 'Tanggal dihidangkan tidak boleh sebelum hari ini (' . $today . ').',
        ]);

        $cartData = json_decode($request->input('cart_data'), true);

        if (!is_array($cartData) || count($cartData) === 0) {
            return back()->withErrors(['error' => 'Keranjang pesanan Anda kosong.']);
        }

        $quantities = [];
        foreach ($cartData as $item) {
            $menuId = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
            $qty = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT);

            if ($menuId === false || $qty === false || $qty < 1) {
                return back()->withErrors(['error' => 'Data keranjang tidak valid. Silakan kosongkan keranjang lalu pilih menu lagi.']);
            }

            $quantities[$menuId] = ($quantities[$menuId] ?? 0) + $qty;
        }

        $menus = Menu::where('is_active', true)
            ->whereIn('id', array_keys($quantities))
            ->get()
            ->keyBy('id');

        if ($menus->count() !== count($quantities)) {
            return back()->withErrors(['error' => 'Ada menu di keranjang yang sudah tidak tersedia. Silakan hapus menu tersebut lalu checkout lagi.']);
        }

        $soldOut = $menus->filter(fn ($menu) => $menu->isSoldOutOn($request->serve_date));
        if ($soldOut->isNotEmpty()) {
            return back()->withErrors(['error' => 'Menu berikut sudah habis (sold out) untuk tanggal ' . $request->serve_date . ': '
                . $soldOut->pluck('name')->implode(', ') . '. Hapus dari keranjang atau pilih tanggal lain.']);
        }

        DB::beginTransaction();
        try {
            $subtotal = 0;
            foreach ($quantities as $menuId => $qty) {
                $subtotal += $menus[$menuId]->price * $qty;
            }

            $activeReservation = Reservation::where('user_id', auth()->id())
                ->whereDate('date', $request->serve_date)
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('time')
                ->first();

            $orderNumber = 'ORD-' . now(self::TIMEZONE)->format('Ymd') . '-' . strtoupper(Str::random(4));
            
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => auth()->id(),
                'reservation_id' => $activeReservation ? $activeReservation->id : null,
                'serve_date' => $request->serve_date,
                'subtotal' => $subtotal,
                'tax' => 0,
                'total' => $subtotal,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
            ]);

            if ($order->payment_method === 'transfer') {
                $order->forceFill(['payment_due_at' => now()->addMinutes(Setting::paymentTimeoutMinutes())])->save();
            }

            foreach ($quantities as $menuId => $qty) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menuId,
                    'quantity' => $qty,
                    'price' => $menus[$menuId]->price,
                ]);
            }

            DB::commit();

            if ($order->payment_method === 'transfer') {
                return redirect()->route('payment.show', $order)
                    ->with('clear_cart', true)
                    ->with('success', 'Pesanan ' . $orderNumber . ' dibuat. Selesaikan pembayaran lalu unggah bukti bayar sebelum batas waktu.');
            }

            return redirect()->route('history')
                ->with('clear_cart', true)
                ->with('success', 'Pesanan sukses! Nomor Pesanan Anda: ' . $orderNumber);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Sistem gagal menyimpan pesanan: ' . $e->getMessage()]);
        }
    }

    public function payment(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 404);

        Order::cancelExpiredUnpaid();
        $order->refresh()->load('orderItems.menu');

        return view('customer.payment', [
            'order' => $order,
            'qrisUrl' => Setting::qrisImageUrl(),
            'bank' => [
                'name' => Setting::get('bank_name'),
                'number' => Setting::get('bank_account_number'),
                'holder' => Setting::get('bank_account_name'),
            ],
        ]);
    }

    public function uploadPaymentProof(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 404);

        Order::cancelExpiredUnpaid();
        $order->refresh();

        if (!$order->isAwaitingTransferPayment()) {
            return redirect()->route('payment.show', $order)
                ->withErrors(['payment_proof' => 'Bukti bayar tidak bisa diunggah: pesanan ini sudah dibayar, sedang diverifikasi, dibatalkan, atau melewati batas waktu.']);
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ], [
            'payment_proof.required' => 'Pilih foto bukti bayar terlebih dahulu.',
            'payment_proof.image' => 'Bukti bayar harus berupa gambar.',
            'payment_proof.mimes' => 'Bukti bayar harus berformat JPG atau PNG.',
            'payment_proof.max' => 'Ukuran bukti bayar maksimal 2 MB.',
            'payment_proof.uploaded' => 'Bukti bayar gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ]);

        $path = $request->file('payment_proof')->store('payment-proofs', 'local');

        $order->forceFill([
            'payment_proof' => $path,
            'payment_proof_uploaded_at' => now(),
            'payment_rejection_note' => null,
            'payment_status' => 'awaiting_verification',
        ])->save();

        return redirect()->route('history')
            ->with('success', 'Bukti bayar untuk pesanan ' . $order->order_number . ' terkirim. Kasir akan memverifikasi pembayaranmu.');
    }
}
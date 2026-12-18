<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class PaymentProofController extends Controller
{
    public function show(Order $order)
    {
        $user = auth()->user();
        $allowed = $order->user_id === $user->id || in_array($user->role, ['cashier', 'owner'], true);

        abort_unless($allowed, 403);
        abort_unless($order->payment_proof && Storage::disk('local')->exists($order->payment_proof), 404);

        return Storage::disk('local')->response($order->payment_proof, null, [
            'Cache-Control' => 'private, no-store',
        ]);
    }
}

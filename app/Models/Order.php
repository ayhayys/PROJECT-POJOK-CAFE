<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'reservation_id',
        'serve_date',
        'subtotal',
        'tax',
        'total',
        'status',
        'payment_status',
        'payment_method',
    ];

    protected $casts = [
        'payment_proof_uploaded_at' => 'datetime',
        'payment_due_at' => 'datetime',
    ];

    public static function promoteDueToPreparing(): int
    {
        return static::where('status', 'pending')
            ->whereDate('serve_date', '<=', now(\App\Http\Controllers\Controller::TIMEZONE)->toDateString())
            ->where(fn ($q) => $q->where('payment_method', '!=', 'transfer')->orWhere('payment_status', 'paid'))
            ->update(['status' => 'preparing']);
    }

    public static function cancelExpiredUnpaid(): int
    {
        return static::where('payment_method', 'transfer')
            ->where('payment_status', 'unpaid')
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('payment_due_at')
            ->where('payment_due_at', '<', now())
            ->update(['status' => 'cancelled']);
    }

    public function isAwaitingTransferPayment(): bool
    {
        return $this->payment_method === 'transfer'
            && $this->payment_status === 'unpaid'
            && $this->status !== 'cancelled'
            && ($this->payment_due_at === null || $this->payment_due_at->isFuture());
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
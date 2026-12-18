<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'qris_image' => null,
        'bank_name' => 'BCA',
        'bank_account_number' => '1234567890',
        'bank_account_name' => 'Pojok Cafe (contoh)',
        'payment_timeout_minutes' => '60',
    ];

    public static function get(string $key): ?string
    {
        $value = static::query()->whereKey($key)->value('value');

        return $value ?? (static::DEFAULTS[$key] ?? null);
    }

    public static function put(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function paymentTimeoutMinutes(): int
    {
        return max(1, (int) static::get('payment_timeout_minutes'));
    }

    public static function qrisImageUrl(): string
    {
        $image = static::get('qris_image');

        return $image ? asset($image) : asset('images/qris-contoh.svg');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'is_active',
    ];

    public const MAX_POPULAR = 4;

    protected $casts = [
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
        'sold_out_date' => 'date:Y-m-d',
    ];

    public function isSoldOutOn(string $date): bool
    {
        return $this->sold_out_date?->toDateString() === $date;
    }

    public function isSoldOutToday(): bool
    {
        return $this->isSoldOutOn(now(\App\Http\Controllers\Controller::TIMEZONE)->toDateString());
    }

    public function scopePopular($query)
    {
        return $query->where('is_active', true)->where('is_popular', true);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
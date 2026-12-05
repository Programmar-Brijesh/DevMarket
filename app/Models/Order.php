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
        'total_amount',
        'status',
        'payment_status',
        'payment_method',
        'transaction_id',
        'payment_screenshot',
        'payment_app',
        'buyer_note',
        'rejection_reason',
        'verified_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'verified_at'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Returns resolved payment screenshot image URL.
     */
    public function getPaymentScreenshotUrlAttribute(): ?string
    {
        if (!$this->payment_screenshot) {
            return null;
        }

        if (str_starts_with($this->payment_screenshot, 'http://') || str_starts_with($this->payment_screenshot, 'https://')) {
            return $this->payment_screenshot;
        }

        return asset('storage/' . $this->payment_screenshot);
    }
}

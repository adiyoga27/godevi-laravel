<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'booking_ref', 'uuid', 'user_id', 'bookable_type', 'bookable_id',
    'item_name', 'unit_price', 'discount_amount', 'pax', 'total_amount',
    'customer_name', 'customer_email', 'customer_phone', 'customer_address',
    'booking_date', 'checkin_date', 'checkout_date', 'nights',
    'payment_status', 'snap_token', 'special_note',
])]
class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bookings';

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'booking_date' => 'date',
            'checkin_date' => 'date',
            'checkout_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bookable(): MorphTo
    {
        return $this->morphTo();
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function scopeByRef($query, string $ref)
    {
        return $query->where('booking_ref', $ref);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('payment_status', $status);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}

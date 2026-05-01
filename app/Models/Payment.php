<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'booking_id', 'order_id', 'transaction_id', 'merchant_id', 'payment_type',
    'gross_amount', 'currency', 'transaction_status', 'fraud_status',
    'signature_key', 'status_code', 'status_message', 'transaction_time',
    'settlement_time', 'raw_response', 'is_processed',
])]
class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected function casts(): array
    {
        return [
            'gross_amount' => 'decimal:2',
            'transaction_time' => 'datetime',
            'settlement_time' => 'datetime',
            'raw_response' => 'array',
            'is_processed' => 'boolean',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'transaction_id',
        'payment_type',
        'payment_proof',
        'gross_amount',
        'transaction_status',
        'raw_response',
        'settlement_time',
        'refund_amount',
        'refunded_at',
    ];

    protected $casts = [
        'gross_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'raw_response' => 'array',
        'settlement_time' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}

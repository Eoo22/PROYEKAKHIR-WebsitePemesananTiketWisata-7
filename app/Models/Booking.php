<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'destination_id',
        'visit_date',
        'subtotal',
        'service_fee',
        'total_amount',
        'customer_name',
        'customer_email',
        'customer_phone',
        'status',
        'payment_deadline',
        'snap_token',
        'payment_method',
        'payment_proof',
        'rejection_reason',
        'rejected_at',
        'refund_amount',
        'refunded_at',
    ];

    public function isExpired(): bool
    {
        if (in_array($this->status, ['PAID', 'WAITING_VERIFICATION', 'CANCELLED'], true)) {
            return false;
        }

        return $this->status === 'EXPIRED'
            || ($this->payment_deadline && now()->greaterThan($this->payment_deadline));
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if (! $this->payment_proof) {
            return null;
        }

        if (str_starts_with($this->payment_proof, 'data:')) {
            return route('bookings.proof-image', $this->booking_code);
        }

        return asset($this->payment_proof);
    }

    protected $casts = [
        'visit_date' => 'date',
        'payment_deadline' => 'datetime',
        'rejected_at' => 'datetime',
        'refunded_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'service_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function details()
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function etickets()
    {
        return $this->hasMany(Eticket::class);
    }

    public function passengers()
    {
        return $this->hasMany(BookingPassenger::class)->orderBy('ticket_number');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}

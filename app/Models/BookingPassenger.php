<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingPassenger extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'eticket_id',
        'ticket_number',
        'full_name',
        'phone',
        'email',
        'nik',
    ];

    // Lindungi NIK agar tidak terekspos pada serialisasi JSON/API default
    protected $hidden = [
        'nik',
    ];

    public function getMaskedNikAttribute(): string
    {
        $nik = (string) $this->nik;
        if (strlen($nik) < 8) {
            return str_repeat('*', strlen($nik));
        }

        return substr($nik, 0, 4) . str_repeat('*', max(4, strlen($nik) - 8)) . substr($nik, -4);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function eticket()
    {
        return $this->belongsTo(Eticket::class);
    }
}

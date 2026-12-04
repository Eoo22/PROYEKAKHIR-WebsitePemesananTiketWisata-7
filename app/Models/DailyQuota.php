<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyQuota extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'visit_date',
        'total_quota',
        'booked_quota',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'total_quota' => 'integer',
        'booked_quota' => 'integer',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function getRemainingQuotaAttribute()
    {
        return max(0, $this->total_quota - $this->booked_quota);
    }
}

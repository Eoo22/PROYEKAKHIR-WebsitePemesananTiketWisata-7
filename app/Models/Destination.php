<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'province_id',
        'city_id',
        'name',
        'slug',
        'description',
        'address',
        'latitude',
        'longitude',
        'default_price',
        'default_quota',
        'operational_cost',
        'opening_hours',
        'is_featured',
        'is_active',
        'operational_status',
        'closed_note',
    ];

    protected $casts = [
        'default_price' => 'decimal:2',
        'operational_cost' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function isOpen(): bool
    {
        return $this->is_active && ($this->operational_status ?? 'buka') === 'buka';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function images()
    {
        return $this->hasMany(DestinationImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(DestinationImage::class)->where('is_primary', true);
    }

    public function ticketPackages()
    {
        return $this->hasMany(TicketPackage::class);
    }

    public function dailyQuotas()
    {
        return $this->hasMany(DailyQuota::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        });

        $query->when($filters['category_id'] ?? null, function ($q, $catId) {
            $q->where('category_id', $catId);
        });

        $query->when($filters['province_id'] ?? null, function ($q, $provId) {
            $q->where('province_id', $provId);
        });

        $query->when($filters['city_id'] ?? null, function ($q, $cityId) {
            $q->where('city_id', $cityId);
        });
    }

    public function getAverageRatingAttribute()
    {
        return round($this->reviews()->where('is_visible', true)->avg('rating') ?: 5.0, 1);
    }
}

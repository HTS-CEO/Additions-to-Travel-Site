<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'name',
        'resort_name',
        'address',
        'description',
        'amenities',
        'photos',
        'price_per_night',
        'contact_email',
        'contact_phone',
        'website',
        'is_featured'
    ];

    protected $casts = [
        'amenities' => 'array',
        'photos' => 'array',
        'is_featured' => 'boolean',
        'price_per_night' => 'decimal:2'
    ];

    /**
     * Get the destination that owns the hotel.
     */
    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    /**
     * Scope for featured hotels
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
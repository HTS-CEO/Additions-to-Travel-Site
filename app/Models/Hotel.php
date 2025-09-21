<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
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
     * Ensure amenities is always an array
     */
    public function getAmenitiesAttribute($value)
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_string($value) && json_decode($value, true)) {
            return json_decode($value, true);
        }

        return [];
    }

    /**
     * Ensure photos is always an array
     */
    public function getPhotosAttribute($value)
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_string($value) && json_decode($value, true)) {
            return json_decode($value, true);
        }

        if (is_string($value) && strpos($value, ',') !== false) {
            return array_filter(array_map('trim', explode(',', $value)));
        }

        return [];
    }
}
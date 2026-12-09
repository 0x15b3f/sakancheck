<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $table = 'sakan_properties';

    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
        'published_at' => 'datetime',
        'verified_at' => 'datetime',
        'monthly_rent' => 'decimal:2',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function scopePublished($query)
    {
        return $query->where('property_status', 'published');
    }

    public function scopeAvailable($query)
    {
        return $query->whereIn('property_status', ['published', 'reserved']);
    }

    public function latestInspection()
    {
        return $this->inspections()->where('inspection_status', 'completed')->latest('completed_at');
    }

    public function averageRating(): ?float
    {
        $avg = $this->reviews()->where('review_status', 'published')->avg('rating');

        return $avg === null ? null : round((float) $avg, 1);
    }

    public function isPublished(): bool
    {
        return $this->property_status === 'published';
    }
}

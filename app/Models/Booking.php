<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'sakan_bookings';

    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $casts = [
        'booking_start' => 'datetime',
        'booking_end' => 'datetime',
        'owner_decision_at' => 'datetime',
        'admin_decision_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public const ACTIVE_STATUSES = ['requested', 'owner_approved', 'confirmed'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function renter()
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function contract()
    {
        return $this->hasOne(Contract::class);
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }

    public function isActive(): bool
    {
        return in_array($this->booking_status, self::ACTIVE_STATUSES, true);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $table = 'sakan_contracts';

    protected $guarded = ['id'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'renter_signed_at' => 'datetime',
        'owner_signed_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function isSigned(): bool
    {
        return $this->renter_signed_at !== null && $this->owner_signed_at !== null;
    }
}

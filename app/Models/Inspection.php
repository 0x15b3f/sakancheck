<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    protected $table = 'sakan_inspections';

    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $casts = [
        'inspection_date' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'electricity_ok' => 'boolean',
        'plumbing_ok' => 'boolean',
        'furniture_ok' => 'boolean',
        'safety_ok' => 'boolean',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}

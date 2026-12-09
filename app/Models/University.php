<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    protected $table = 'sakan_universities';

    protected $guarded = ['id'];

    public function properties()
    {
        return $this->hasMany(Property::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'sakan_payments';

    protected $guarded = ['id'];

    protected $casts = ['due_date' => 'date', 'paid_at' => 'datetime', 'amount' => 'decimal:2'];

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
}

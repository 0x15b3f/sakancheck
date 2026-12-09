<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectProfile extends Model
{
    protected $table = 'project_user_profiles';

    protected $guarded = ['id'];

    protected $casts = ['profile_data' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

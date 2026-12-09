<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $casts = ['read_at' => 'datetime', 'created_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function notifyUser(int $userId, string $title, string $body): self
    {
        return static::create([
            'project_id' => Project::SAKAN,
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
        ]);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }
}

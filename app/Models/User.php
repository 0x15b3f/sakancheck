<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $hidden = ['password_hash'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function profile()
    {
        return $this->hasOne(ProjectProfile::class);
    }

    public function membership()
    {
        return $this->hasOne(ProjectMembership::class);
    }

    public function roleCode(): ?string
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->firstWhere('project_id', Project::SAKAN) ?->role_code
                ?? $this->roles->first()?->role_code;
        }

        return $this->roles()->where('project_id', Project::SAKAN)->value('role_code');
    }

    public function hasRole(string ...$codes): bool
    {
        return in_array($this->roleCode(), $codes, true);
    }

    public function isActive(): bool
    {
        return $this->account_status === 'active';
    }

    public function profileData(): array
    {
        return $this->profile?->profile_data ?? [];
    }

    public function homeRoute(): string
    {
        return route('home');
    }
}

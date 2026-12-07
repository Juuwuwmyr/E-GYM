<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password'      => 'hashed',
            'is_active'     => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    // Scope to admin role
    protected static function booted(): void
    {
        static::addGlobalScope('admin_roles', function ($query) {
            $query->where('role', 'admin');
        });
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }

    public function getFullRoleLabelAttribute(): string
    {
        return match($this->role) {
            'admin'     => 'Administrator',
            'organizer' => 'Organizer',
            default     => 'User',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Organizer extends Authenticatable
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

    // Scope to only organizer role
    protected static function booted(): void
    {
        static::addGlobalScope('organizer_role', function ($query) {
            $query->where('role', 'organizer');
        });
    }

    public function getFullNameAttribute(): string
    {
        return $this->name;
    }

    public function eventRequests()
    {
        return $this->hasMany(EventRequest::class, 'organizer_id');
    }
}

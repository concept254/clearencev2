<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = [];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'date_of_birth' => 'date',
        ];
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'staff'], true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function documents()
    {
        return $this->hasMany(UserDocument::class);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return \App\Support\Media::url($this->avatar);
    }

    /** Percentage of the profile fields that are filled in. */
    public function profileCompletion(): int
    {
        $fields = ['name', 'phone', 'avatar', 'about', 'profession', 'date_of_birth', 'nationality', 'address_line1', 'city', 'country', 'postal_code'];
        $done = collect($fields)->filter(fn ($f) => filled($this->{$f}))->count();

        return (int) round($done / count($fields) * 100);
    }
}

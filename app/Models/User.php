<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // User types
    const TYPE_MEMBER = 1;
    const TYPE_PARENT = 2;
    const TYPE_ADMIN = 3;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'zalo_id',
        'google_id',
        'name',
        'email',
        'password',
        'avatar',
        'phone',
        'address',
        'type',
        'province_id',
        'ward_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'type' => 'integer',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->type === self::TYPE_ADMIN;
    }

    /**
     * Check if user is member
     */
    public function isMember(): bool
    {
        return $this->type === self::TYPE_MEMBER;
    }

    /**
     * Check if user is parent
     */
    public function isParent(): bool
    {
        return $this->type === self::TYPE_PARENT;
    }

    /**
     * Get user type label
     */
    public function getTypeLabel(): string
    {
        return match($this->type) {
            self::TYPE_MEMBER => 'Member',
            self::TYPE_PARENT => 'Parent',
            self::TYPE_ADMIN => 'Admin',
            default => 'Không xác định'
        };
    }

    public function getAvatarAttribute($value)
    {
        // If avatar is a URL (from Google/Zalo), return as is
        if ($value && (str_starts_with($value, 'http://') || str_starts_with($value, 'https://'))) {
            return $value;
        }

        // If avatar is a local file path, return with storage prefix
        return $value ? asset('storage/' . $value) : null;
    }
}

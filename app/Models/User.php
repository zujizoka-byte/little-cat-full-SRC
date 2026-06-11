<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    // User types
    const TYPE_MEMBER = 1;
    const TYPE_PARENT = 2;
    const TYPE_ADMIN = 3;
    const TYPE_MOD = 4;

    /** Mục tiêu học của con (lưu trong child_learning_goals) */
    public const LEARNING_GOAL_ENGLISH = 'english';

    public const LEARNING_GOAL_MATH = 'math';

    public const LEARNING_GOAL_CHINESE = 'chinese';

    public const LEARNING_GOAL_JAPANESE = 'japanese';

    public const LEARNING_GOAL_PROGRAMMING = 'programming';

    public const LEARNING_GOAL_KEYS = [
        self::LEARNING_GOAL_ENGLISH,
        self::LEARNING_GOAL_MATH,
        self::LEARNING_GOAL_CHINESE,
        self::LEARNING_GOAL_JAPANESE,
        self::LEARNING_GOAL_PROGRAMMING,
    ];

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
        'email_verified_at',
        'is_manual_verify',
        'password',
        'avatar',
        'phone',
        'address',
        'type',
        'province_id',
        'ward_id',
        'child_name',
        'child_birth_year',
        'child_learning_goals',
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
            'is_manual_verify' => 'boolean',
            'password' => 'hashed',
            'type' => 'integer',
            'child_birth_year' => 'integer',
            'child_learning_goals' => 'array',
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
     * Check if user is moderator
     */
    public function isMod(): bool
    {
        return $this->type === self::TYPE_MOD;
    }

    /**
     * Check if user is admin or moderator
     */
    public function isAdminOrMod(): bool
    {
        return in_array($this->type, [self::TYPE_ADMIN, self::TYPE_MOD]);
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
            self::TYPE_MOD => 'Moderator',
            default => 'Không xác định'
        };
    }

    public function getAvatarAttribute($value)
    {
        // If avatar is a URL (from Google/Zalo), return as is
        if (str_starts_with($value, 'https://')) {
            return $value;
        }

        return $value ? asset('storage/' . $value) : null;
    }

    public function storyHistories(): HasMany
    {
        return $this->hasMany(StoryHistory::class);
    }
}

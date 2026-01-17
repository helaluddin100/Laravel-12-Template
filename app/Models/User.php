<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        // Basic Info
        'name',
        'email',
        'mobile',
        'password',
        'email_verified_at',
        'mobile_verified_at',
        
        // Role
        'role',
        
        // OAuth - Google
        'google_id',
        'google_email',
        'google_avatar',
        
        // OAuth - Facebook
        'facebook_id',
        'facebook_email',
        'facebook_avatar',
        
        // Mobile App Fields
        'device_id',
        'fcm_token',
        'device_type',
        'app_version',
        
        // Bangladesh Specific
        'nid',
        'date_of_birth',
        'gender',
        'address',
        'division',
        'district',
        'upazila',
        'union',
        'post_code',
        
        // Profile
        'avatar',
        'bio',
        
        // Referral
        'referral_code',
        'referred_by',
        'is_active',
        'is_verified',
        'last_login_at',
        'last_login_ip',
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
            'mobile_verified_at' => 'datetime',
            'date_of_birth' => 'date',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }
}

<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Patient;
use App\Models\Reservation;
use App\Models\Attendance;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'google_id',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
        ];
    }

    /**
     * Role Helpers
     * These methods prevent the "Call to undefined method" errors 
     * in your navigation and dashboard views.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDoctor(): bool
    {
        return $this->role === 'doctor';
    }

    public function isReceptionist(): bool
    {
        return $this->role === 'receptionist';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Relationships
     */
    public function attendances() 
    {
        return $this->hasMany(Attendance::class);
    }

    public function reservations()
{
    return $this->hasMany(Reservation::class);
}


public function hasRole(string $role): bool
{
    // Adjust 'role' to match the actual column name in your database
    return $this->role === $role;
}


public function patient()
{
    return $this->hasOne(Patient::class, 'phone', 'phone'); 
}
}

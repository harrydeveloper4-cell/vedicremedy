<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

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
        'place_of_birth',
        'date_of_birth',
        'time_of_birth',
        'role',
        'status',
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id');
    }
    
    /**
     * Get the professional application for the user.
     */
    public function professionalApplication()
    {
        return $this->hasOne(ProfessionalApplication::class);
    }
    
    /**
     * Check if user is a professional.
     */
    public function isProfessional()
    {
        return $this->role === 'professional';
    }
    
    /**
     * Check if user's professional application is pending.
     */
    public function isPending()
    {
        return $this->role === 'professional_pending' || $this->status === 'pending';
    }
    
    /**
     * Check if user's professional application is rejected.
     */
    public function isRejected()
    {
        return $this->status === 'rejected';
    }
    
}

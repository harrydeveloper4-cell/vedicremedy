<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class ProfessionalAccount extends Authenticatable {
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'password',
        'expertise',
        'status',
        'experience',
    ];

    public function application()
    {
        return $this->hasOne(ProfessionalApplication::class);
    }

    protected $hidden = [
        'password',
    ];
    public function professional() {
        return $this->belongsTo(ProfessionalAccount::class, 'professional_id');
    }
    
}

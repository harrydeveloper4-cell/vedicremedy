<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingAssign extends Model
{
    use HasFactory;

    protected $fillable = ['booking_id', 'professional_id', 'status'];

    public function booking()
{
    return $this->belongsTo(Booking::class, 'booking_id');
}

    

    public function professional()
    {
        return $this->belongsTo(ProfessionalAccount::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'service_type',
        'date',
        'time_slot',
        'status',
        'payment_status',
        'first_name',
        'last_name',
        'email',
        'phone',
        'city',
        'state',
        'image_path',
        'message',
        'price',
        'rescheduled_count',
        'original_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
    public function bookingAssigns()
    {
        return $this->hasMany(BookingAssign::class, 'booking_id');
    }

    public function refundRequest()
    {
        return $this->hasOne(RefundRequest::class, 'booking_id');
    }
}

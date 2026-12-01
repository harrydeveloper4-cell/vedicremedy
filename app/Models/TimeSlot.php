<?php

namespace App\Models;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'date', 'time', 'status'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}

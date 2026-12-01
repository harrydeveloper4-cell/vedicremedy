<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoConference extends Model
{
    use HasFactory;

    protected $table = 'video_conferences'; // Table ka naam

    protected $fillable = [
        'service_id',
        'description',
        'date',
        'time',
        'duration',
        'price',
        'meeting_link',
        'status',
    ];

    // Accessor for full datetime
    public function getFullDateTimeAttribute()
    {
        return $this->date . ' ' . $this->time;
    }
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}

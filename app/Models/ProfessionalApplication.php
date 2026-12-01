<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfessionalApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'professional_account_id',
        'profession',
        'experience',
        'documents',
        'admin_notes',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'documents' => 'array',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Get the professional account that owns the application.
     */
    public function professionalAccount()
    {
        return $this->belongsTo(ProfessionalAccount::class);
    }

    /**
     * Get the admin who reviewed the application.
     */
    public function reviewer()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'reviewed_by');
    }
}

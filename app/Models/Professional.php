<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Professional extends Authenticatable
{
    protected $guard = 'professional';
    protected $table = 'professional_accounts';

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password'];
}

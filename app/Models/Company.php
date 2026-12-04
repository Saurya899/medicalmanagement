<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'companyname',
        'partenerstatus',
        'contactperson',
        'location',
        'stockcount',
        'email',
        'phone',
        'desc'
    ];
}

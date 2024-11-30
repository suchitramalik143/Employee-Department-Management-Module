<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $table = 'appointments';
    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'email',
        'contact_method',
        'mobile_number',
        'address',
        'prefferd_contact_time',
        'status',
    ];

}

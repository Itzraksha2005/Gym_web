<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class trainer extends Model
{
     protected $table='trainer';
     protected $fillable=[
        'name',
        'photo',
        'specialization',
        'experience',
        'bio',
        'phone',
     ];
}

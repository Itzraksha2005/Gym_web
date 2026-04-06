<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;


class trainer extends Authenticatable 
{
     protected $table='trainer';
     protected $fillable=[
        'name',
        'photo',
        'specialization',
        'experience',
        'bio',
        'phone',
        'email',
        'password'

     ];
}

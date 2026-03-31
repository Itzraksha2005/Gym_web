<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class member_plan extends Model
{
    protected $table='member_plan';
    protected $fillable=[
        'plan_name',
        'plan_price',
        'plan_duration',
        'plan_description',
        
    ];
    
}

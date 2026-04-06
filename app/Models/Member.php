<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table='member';
    protected $fillable=['name','email','phone','plan','join_date','expiry_date','status','role','password','trainer_id'];

    public function getStatusAttribute($value)
{
    if ($this->expiry_date && $this->expiry_date < now()) {
        return 'expired';
    }
    return $value;
}

}


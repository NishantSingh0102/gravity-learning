<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ["c_name","c_t_name","c_duration","c_price","c_description","c_image"];

    protected $primaryKey = 'c_id';

}

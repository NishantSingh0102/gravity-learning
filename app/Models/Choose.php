<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Choose extends Model
{
    protected $fillable = ["c_title","c_description","c_image",];
    protected $primaryKey = 'c_id';
}

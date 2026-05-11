<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    protected $fillable = ["t_name","t_number","t_email","t_description"];

    protected $primaryKey = "t_id";
}

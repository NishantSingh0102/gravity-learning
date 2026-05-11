<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;


class Test extends Model
{
    protected $fillable = ["t_title","c_id","t_t_mark","t_date","t_time","t_link","t_description"];
    public function course(){
        return $this->belongsTo(Course::class,'c_id');
    }
    protected $primaryKey = "t_id";
    
    
}

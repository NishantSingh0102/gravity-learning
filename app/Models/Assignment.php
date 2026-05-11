<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class Assignment extends Model
{
    protected $fillable = ["a_title","c_id","a_t_mark","a_d_date","a_description","a_file"];
    
    function course(){
        return $this->belongsTo(Course::class,'c_id');
    }
    protected $primaryKey = "a_id";

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class,'a_id');
    }
    
}

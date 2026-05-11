<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentCourse extends Model
{
    protected $fillable = ["chapter_title","c_id","c_trainer_name","c_description","c_file"];
    function course(){
        return $this->belongsTo(Course::class,'c_id');
    }
    protected $primaryKey = "course_id";
}

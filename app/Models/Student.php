<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Course;

class Student extends Model
{
    protected $fillable = ["u_id","c_id","student_name","student_phone","student_email","student_payment_id","student_password"];

    function course(){
        return $this->belongsTo(Course::class,'c_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'u_id','s_id');
    }
    protected $primaryKey = "s_id";
}

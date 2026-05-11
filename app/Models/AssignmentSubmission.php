<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
    protected $primaryKey = "as_id";

    protected $fillable = [
        "a_id",
        "s_id",
        "as_file",
        "marks",
        "status"
    ];

    public function student()
    {
        return $this->belongsTo(Student::class,'s_id');
    }   
    public function assignment()
    {
        return $this->belongsTo(Assignment::class, 'a_id');
    }
}

<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Test;

class TestController extends Controller
{
   public function test()
{
    $studentId = session('studentId');
    $student = Student::find($studentId);

    $courseIds = Student::where('u_id',$student->u_id)->pluck('c_id');

    $tests = Test::with('course')->whereIn('c_id',$courseIds)->get();

    return view('student.test',compact('tests'));
}
}
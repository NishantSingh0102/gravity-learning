<?php

namespace App\Http\Controllers\student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentCourse;



class CourseController extends Controller
{
    // public function course(){
    //     $studentId = session('studentId');
    //     $course = Student::where('s_id', $studentId)->with('course');
    //     return view('student/course',compact('course'));
    // }

    // if login on user then student it will see the course 

    //  public function course(){
    //     $userId = auth()->id();
    //     $enrollments = Student::with('course')->where('u_id', $userId)->get();
    //     $courses = $enrollments->pluck('course')->filter();
    //     return view('student/course', compact('courses'));
    // }
    
    // only student login then it can see

    public function course(){
        $studentId = session('studentId');
        $student = Student::find($studentId);
        $enrollments = Student::with('course')->where('u_id', $student->u_id)->where('status', 'verified')->get();
        $courses = $enrollments->pluck('course')->filter();
        return view('student.course', compact('courses','enrollments'));
    }
    
    public function video($c_id)
    {
        $studentId = session('studentId');
        $student = Student::findOrFail($studentId);
        $enrolled = Student::where('u_id',$student->u_id)
            ->where('c_id',$c_id)
            ->where('status','verified')
            ->exists();

        if(!$enrolled){
            return redirect()->back()->with('msg','Course not accessible');
        }
        // get chapters of that course
        $studentcourse = StudentCourse::where('c_id',$c_id)->get();
        return view('student.resume',compact('studentcourse'));
    }

}

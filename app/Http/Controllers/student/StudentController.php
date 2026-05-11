<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;


class StudentController extends Controller
{
  public function login(){ 
      return view('student.login'); 
  }

  public function logincreate(Request $request){ 
        $request->validate([
            "phone" => "required",
            "password" => "required", 
        ]);

        $checkstudent = Student::where('student_phone', $request->phone)->first();
        if(!$checkstudent) {
            return redirect('/student-login')->with('msg', 'Invalid Phone/Password');
        }

        if($checkstudent->student_password != $request->password) {
            return redirect('/student-login')->with('msg', 'Invalid Phone/Password');
        }
        if($checkstudent->status != "verified") {
            return redirect('/student-login')->with('msg', 'You Are Not Verified');
        }

        session([
            'studentLogin' => true,
            'studentName'  => $checkstudent->student_name,
            'studentId'    => $checkstudent->s_id,
        ]);

        return redirect('/student')->with('msg', 'Login Success');
    }

    public function dashboard(){
        $studentId = session('studentId'); 
        $student = Student::find($studentId);
        $totalCourses = $student ? Student::where('u_id', $student->u_id)->where('status', 'verified')->count() : 0;

        // $totalCourses = $student ? Student::where('u_id', $student->u_id)->count() : 0;

        return view('student.dashboard', compact('totalCourses'));
    }


//    public function profile(){
    //     $s_id = session('studentId');
    //     $student = Student::with('user')->find($s_id);
    //     $studentEnrollments = Student::with('course')->where('u_id', $student->u_id)->where('status', 'verified')->get();
    //     return view('student.profile', compact('student','studentEnrollments'));
    //  }
    public function profile(){
        $s_id = session('studentId');

        $student = Student::with('user')->find($s_id);

        $studentEnrollments = Student::with('course')
            ->where('u_id', $student->u_id)
            ->where('status', 'verified')
            ->get();

        // Create comma-separated string of course names
        $courseNames = $studentEnrollments->pluck('course.c_name')->filter()->implode(', ');

        return view('student.profile', compact('student','courseNames'));
    }
    

    

    public function updateprofile(){
        return view('student.update_profile');
    }

    public function logout()
    {
        session()->flush(); // remove all session data
        return redirect('/student-login')->with('msg', 'Logout Successfully');
    }
}
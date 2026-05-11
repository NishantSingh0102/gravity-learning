<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;





class StudentController extends Controller
{
    public function student(){
        $student = Student::all(); 
        return view('admin/student',compact('student'));
    }
    public function studentdetail($s_id){
        $student = Student::find($s_id);
        $user = User::find($s_id);
        return view('admin/student-detail',compact('student','user'));
    }    

    public function verify($s_id){
        $student = Student::find($s_id);
        $student->status = 'verified';
        $student->save();
        return redirect()->back();
    }

    public function unverify($s_id){
        $student = Student::find($s_id);
        $student->status = 'not verified';
        $student->save();
        return redirect()->back();
    }

    public function deletestudent($s_id){
        $student = Student::find($s_id);
        $student->delete();
        return redirect()->back()->with('msg','Student Deleted Successfully');
    }
}

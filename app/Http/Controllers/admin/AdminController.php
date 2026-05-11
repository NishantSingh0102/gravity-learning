<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Models\Assignment;
use App\Models\Test;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\Certificate;


class AdminController extends Controller{

  public function dashboard(){ 
    $totalCourses = Course::count();
    $popular = Course::inRandomOrder()->limit(3)->get();
    $totalUser = User::count();
    $recent = User::latest()->take(3)->get();
    $totalStudents = Student::count();
    $recentstudent = Student::inRandomOrder()->latest()->take(3)->get();
    $totalAssignments = Assignment::count();
    $totalTest = Test::count();
    $totaltrainer = Trainer::count();
    $totalcertificate = Certificate::count();
    return view('admin.dashboard',compact('totalCourses','totalUser','popular','recent','totalAssignments','totalTest','totalStudents','recentstudent','totaltrainer','totalcertificate')); 
    
  }

}

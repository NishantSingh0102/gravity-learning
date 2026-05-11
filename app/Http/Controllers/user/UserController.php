<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Choose;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;

class UserController extends Controller
{
    public function user(){
        $courses = Course::inRandomOrder()->limit(6)->get();
        $chooses = Choose::inRandomOrder()->limit(3)->get();
        $users = User::all();
        return vieW('user/dashboard',compact('courses','chooses','users'));
    }

    // Protected: All courses
    public function course() {
        if(!Auth::check()) {
            return redirect('/user/login')->with('msg','Please login to view courses.');
        }
        $courses = Course::all();
        $chooses = Choose::all();
        return view('user.course', compact('courses','chooses'));
    }
    

    // Protected: Course detail
    // public function detail($c_id) {
    //     if(!Auth::check()) {
    //         return redirect('/user/login')->with('msg','Please login to view course details.');
    //     }
    //     $course_detail = Course::findOrFail($c_id);
    //     $popular = Course::inRandomOrder()->limit(4)->get();
    //     return view('user.detail', compact('course_detail', 'popular'));
    // } 

    public function detail($c_name) {
        if(!Auth::check()) {
            return redirect('/user/login')->with('msg','Please login to view course details.');
        }
        // $course_detail = Course::findOrFail($c_name);
        $course_detail = Course::where('c_name', $c_name)->firstOrFail();
        $popular = Course::inRandomOrder()->limit(4)->get();
        return view('user.detail', compact('course_detail', 'popular'));
    } 

    public function about(){
        $chooses = Choose::inRandomOrder()->limit(3)->get();
        return view('user/about', compact('chooses'));
    }

    public function contact(){
        return view('user/contact');
    }


    

    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required'
        ]);

        Mail::to('nishant.rajput0102@gmail.com')
            ->send(new WelcomeMail($request->all()));

        return back()->with('success', 'Message Sent Successfully!');
    }
}

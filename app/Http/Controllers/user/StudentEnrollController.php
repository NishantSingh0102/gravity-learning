<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\User;
use App\Models\Course;


class StudentEnrollController extends Controller
{
        public function enrolllogin($c_id){
            $course_detail = Course::findOrFail($c_id);
            $user = auth()->user();

            return view('user.enroll-login', compact('course_detail', 'user'));
        }

// if click on pay then qr display
        // public function generateQrcode(Request $request)
        // {
        //     if($request->action == "pay") {

        //         $qrCode = QrCode::size(250)
        //             ->generate($request->qrData);

        //         return back()->with('qrCode', $qrCode);
        //     }

        //     if($request->action == "submit") {

        //         if(empty($request->payment_id)){
        //             return back()->with('error', 'Payment ID required!');
        //         }

        //         // Save logic here
        //         return redirect()->route('enroll-login', $request->c_id)->with('success', 'Enroll Successfully');
        //     }
        // }

// qr display code
        // public function generateQrcode(Request $request){
        //     $qrCode = QrCode::size(250)
        //         ->generate($request->qrData);

        //     return back()->with('qrCode', $qrCode);
        // }

// to add my upi id for payment 
        public function generateQrcode(Request $request){
            $amount = $request->amount; // pass this from form
            $upi = "upi://pay?pa=yourupi@okaxis&pn=Course Payment&am=".$amount."&cu=INR";
            $qrCode = QrCode::size(250)->generate($upi);

            return back()->with('qrCode', $qrCode);
        }


        public function createstudent(Request $request, $c_id){
            $request->validate([
                "student_name" => "required",
                "student_phone" => "required",
                "student_email" => "required",
                "student_payment_id" => "required|unique:students,student_payment_id",
                "student_password" => "required",
                
            ]); 

            Student::create([
                "u_id" => auth()->id(),
                "c_id" => $c_id,
                "student_name" => $request->student_name,
                "student_phone" => $request->student_phone,
                "student_email" => $request->student_email,
                "student_payment_id" => $request->student_payment_id,
                // "student_password" => bcrypt($request->student_password),
                "student_password" => $request->student_password,
            ]);

            return redirect()->route('student-login')->with('success', 'Enrollment successful! Please login.');

        }
}

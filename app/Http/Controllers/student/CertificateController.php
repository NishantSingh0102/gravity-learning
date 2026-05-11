<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Certificate;

class CertificateController extends Controller
{
    // Show certificates for the logged-in student
    public function index()
    {
        $studentId = session('studentId');
        $student = Student::find($studentId);
        $courseIds = Student::where('u_id', $student->u_id)->pluck('c_id');
        $certificates = Certificate::with('course')->whereIn('c_id', $courseIds)->get();

        return view('student.certificate', compact('certificates', 'student'));
    }

    public function download($id)
    {
        $studentId = session('studentId');
        $student = Student::find($studentId);

        $certificate = Certificate::with('course')->findOrFail($id);

        $name = $student->student_name;
        $course = $certificate->course->c_name;
        $current_date = date('d-m-Y');

        // Load certificate base image
        $image = imagecreatefrompng(public_path('certificate.png'));

        // Text color
        $color = imagecolorallocate($image, 19, 21, 22);

        // Fonts
        $font_normal = realpath(public_path('fonts/ALGER.TTF'));
        $font_bold   = realpath(public_path('fonts/TIMES.TTF'));
        $font_style  = realpath(public_path('fonts/BOD_PSTC.TTF'));

        // Messages
        $message_1 = "Proudly Presented to";
        $message_2 = "This Certificate of Completion is to certify that";
        $message_4 = "has successfully completed the course";

        // Add text to image
        imagettftext($image, 50, 0, 760, 630, $color, $font_bold, $message_1);
        imagettftext($image, 40, 0, 530, 730, $color, $font_bold, $message_2);
        imagettftext($image, 50, 0, 850, 840, $color, $font_normal, $name);
        imagettftext($image, 40, 0, 590, 910, $color, $font_bold, $message_4);
        imagettftext($image, 50, 0, 800, 990, $color, $font_bold, $course);
        imagettftext($image, 30, 0, 420, 1080, $color, $font_normal, $current_date);

        // Stream image as response
        return response()->stream(function() use ($image) {
            imagepng($image);
            imagedestroy($image);
        }, 200, ['Content-Type' => 'image/png']);
    }
}

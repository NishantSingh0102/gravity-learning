<?php

use Illuminate\Support\Facades\Route;
// admin
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\LoginController;
use App\Http\Controllers\admin\UserController as UseController;
use App\Http\Controllers\admin\StudentController as StuController;
use App\Http\Controllers\admin\CourseController as CoursController;
use App\Http\Controllers\admin\AssignmentController as AssignController;
use App\Http\Controllers\admin\TestController as TesController;
use App\Http\Controllers\admin\StudentCourseController;
use App\Http\Controllers\admin\TrainerController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\admin\HomeTrainerController;


// student
use App\Http\Controllers\student\StudentController;
use App\Http\Controllers\student\CourseController;
use App\Http\Controllers\student\AssignmentController;
use App\Http\Controllers\student\TestController;
use App\Http\Controllers\Student\CertificateController as CertiController;

// user
use App\Http\Controllers\user\UserController;
use App\Http\Controllers\user\LoginController as LogController;
use App\Http\Controllers\user\AuthController;
use App\Http\Controllers\user\ChatController;
use App\Http\Controllers\user\StudentEnrollController;


// Admin routes

Route::middleware('adminAuth')->group(function () {
    Route::get('/admin',[AdminController::class,'dashboard']);
});
Route::get('/admin/login',[LoginController::class,'login']);
Route::post('/admin/login',[LoginController::class,'logincreate']);
Route::get('/admin/logout',[LoginController::class,'logout'])->name('admin.logout');

Route::get('/admin/student',[StuController::class,'student']);
Route::get('/admin/student-detail/{s_id}',[StuController::class,'studentdetail']);

Route::get('/admin/user', [UseController::class, 'usersList']);
Route::delete('admin/delete-user/{id}', [UseController::class, 'userdelete']);

Route::get('/admin/add-course',[CoursController::class,'addcourse']);
Route::post('/admin/add-course',[CoursController::class,'createcourse']);
Route::get('/admin/view-course',[CoursController::class,'viewcourse']);
Route::get('/admin/edit-course/{c_id}',[CoursController::class,'editcourse']);
Route::put('/admin/edit-course/{c_id}',[CoursController::class,'updatecourse']);
Route::delete('/admin/delete-course/{c_id}',[CoursController::class,'deletecourse']);

Route::get('/admin/add-student-course',[studentCourseController::class,'addstudentcourse']);
Route::post('/admin/add-student-course',[studentCourseController::class,'createstudentcourse']);
Route::get('/admin/view-student-course',[studentCourseController::class,'viewstudentcourse']);
Route::get('/admin/edit-student-course/{course_id}',[studentCourseController::class,'editstudentcourse']);
Route::put('/admin/edit-student-course/{course_id}',[studentCourseController::class,'updatestudentcourse']);
Route::delete('/admin/delete-student-course/{course_id}',[studentCourseController::class,'deletestudentcourse']);

Route::get('/admin/add-assignment',[AssignController::class,'addassignment']);
Route::post('/admin/add-assignment',[AssignController::class,'createassignment']);
Route::get('/admin/view-assignment',[AssignController::class,'viewassignment']);
Route::get('/admin/edit-assignment/{a_id}',[AssignController::class,'editassignment']);
Route::put('/admin/edit-assignment/{a_id}',[AssignController::class,'updateassignment']);
Route::get('/admin/student-assignment',[AssignController::class,'studentassignment']);
Route::delete('/admin/delete-assignment/{a_id}',[AssignController::class,'deleteassignment']);

// assignment submit
Route::get('/admin/delete-submission/{id}',[AssignController::class,'deleteSubmission'])->name('admin.delete.submission');

// Route::get('/admin/add-test',[TesController::class,'addtest']);
// Route::post('/admin/add-test',[TesController::class,'createtest']);
// Route::get('/admin/view-test',[TesController::class,'viewtest']);
// Route::get('/admin/edit-test/{t_id}',[TesController::class,'edittest']);
// Route::put('/admin/edit-test/{t_id}',[TesController::class,'updatetest']);
// Route::delete('/admin/delete-test/{t_id}',[TesController::class,'deletetest']);

Route::controller(TesController::class)->group(function (){
    Route::get('admin/add-test','addtest');
    Route::post('/admin/add-test','createtest');
    Route::get('/admin/view-test','viewtest');
    Route::get('/admin/edit-test/{t_id}','edittest');
    Route::put('/admin/edit-test/{t_id}','updatetest');
    Route::delete('admin/delete-test/{t_id}','deletetest');
});

Route::get('/admin/add-choose',[TesController::class,'choose']);
Route::post('/admin/add-choose',[TesController::class,'choosecreate']);
Route::get('/admin/view-choose',[TesController::class,'viewchoose']);
Route::get('/admin/edit-choose/{c_id}',[TesController::class,'editchoose']);
Route::put('/admin/edit-choose/{c_id}',[TesController::class,'updatechoose']);
Route::delete('/admin/delete-choose/{c_id}',[TesController::class,'deletechoose']);

// Route::controller(TesController::class)->group(function (){
//     Route::get('/admin/add-choose','choose');
//     Route::post('/admin/add-choose','choosecreate');
    
// });


Route::get('/admin/add-trainer',[TrainerController::class,'addtrainer']);
Route::post('/admin/add-trainer',[TrainerController::class,'createtrainer']);
Route::get('/admin/view-trainer',[TrainerController::class,'viewtrainer']);
Route::get('/admin/edit-trainer/{t_id}',[TrainerController::class,'edittrainer']);
Route::put('/admin/edit-trainer/{t_id}',[TrainerController::class,'updatetrainer']);
Route::delete('/admin/delete-trainer/{t_id}',[TrainerController::class,'deletetrainer']);

Route::get('/admin/add-certificate',[CertificateController::class,'create']);
Route::post('/admin/add-certificate',[CertificateController::class,'store']);
Route::get('/admin/view-certificate',[CertificateController::class,'view']);
Route::get('/admin/edit-certificate',[CertificateController::class,'edit']);
Route::put('/admin/edit-certificate',[CertificateController::class,'update']);
Route::delete('/admin/delete-certificate/{certi_id}',[CertificateController::class,'delete']);

Route::get('/admin/verify-student/{s_id}', [StuController::class,'verify'])->name('student.verify');
Route::get('/admin/unverify-student/{s_id}', [StuController::class,'unverify'])->name('student.unverify');
Route::delete('/admin/delete-student/{s_id}',[StuController::class,'deletestudent']);

Route::get('/admin/add-hometrainer',[HomeTrainerController::class,'hometrainer']);







// students routes

Route::middleware('studentAuth')->group(function () {
Route::get('/student',[StudentController::class,'dashboard']);

Route::get('/student/profile',[StudentController::class,'profile']);
Route::get('/student/update_profile',[StudentController::class,'updateprofile']);

Route::get('/student/course',[CourseController::class,'course']);
Route::get('/student/resume/{c_id}',[CourseController::class,'video']);
Route::get('/student/test',[TestController::class,'test']);

Route::get('/student/assignment',[AssignmentController::class,'assignment']);
Route::post('/student/assignmentsubmit',[AssignmentController::class,'submitAssignment'])->name('assignment.submit');});


Route::get('/student-login',[StudentController::class,'login'])->name('student-login');
Route::post('/student-login',[StudentController::class,'logincreate']);
Route::post('/student-logout',[StudentController::class,'logout'])->name('student-logout');

Route::get('/student/certificate',[CertiController::class,'index']);
Route::get('/certificate/download/{id}',[CertiController::class,'download']);




// User 
Route::get('/',[UserController::class,'user']);
Route::get('/user/detail/{c_name}', [UserController::class, 'detail'])->name('user.detail');
Route::middleware(['auth'])->group(function () {
    Route::get('user/course',[UserController::class,'course']);
});
Route::get('/user/about',[UserController::class,'about']);

Route::get('/user/login',[LogController::class,'login']);
Route::get('/user/register',[LogController::class,'register']);

Route::get('/user/login',[AuthController::class,'login']);
Route::post('login-user',[AuthController::class,'loginUser']);
Route::post('/register-user',[AuthController::class,'registerUser']);
Route::post('/user/logout',[AuthController::class,'logout'])->name('user.logout');

Route::get('enroll-login/{c_id}', [StudentEnrollController::class, 'enrolllogin'])->name('enroll-login');
Route::post('enroll-login', [StudentEnrollController::class, 'generateQrcode'])->name('generate-qr-code');
Route::post('enroll-login/{c_id}', [StudentEnrollController::class, 'createstudent'])->name('create-student');

Route::get('/user/contact',[UserController::class,'contact']);
Route::post('/contact-send', [UserController::class, 'send'])->name('contact.send');

Route::view('user/privacy','user/privacy');

Route::get('/chat-test', [ChatController::class, 'testAI']);
Route::get('/user/chat', [ChatController::class, 'chat']);
Route::post('/user/chat/send', [ChatController::class, 'send']);
<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\StudentCourse;
use App\Models\Trainer;


class StudentCourseController extends Controller
{
    public function addstudentcourse(){
        $courses = Course::all();
        $trainer = Trainer::all();
        return view('admin/add-student-course',compact('courses','trainer'));
    }

    public function createstudentcourse(Request $request){
       $request->validate([
            "chapter_title"=>"required",
            "c_id"=>"required",
            "c_trainer_name"=>"required",
            "c_description"=>"required",
            "c_file"=>"required",
       ],[
        'chapter_title.required' => 'Chapter Title Can not be Empty',      
        'c_description.required' => 'Chapter Description Can not be Empty',      
        'c_file.required' => 'Chapter Video Can not be Empty',      
        // 'c_file.video' => 'Chapter Video File only required video file(MP4, etc...)',      
       ]);
        StudentCourse::create([
            "chapter_title" => $request -> chapter_title,
            "c_id" => $request -> c_id,
            "c_trainer_name" => $request -> c_trainer_name,
            "c_description" => $request -> c_description,
            "c_file" => $request->file('c_file')->store('studentcourse','public')
        ]);
        return redirect('admin/add-student-course')->with('msg','Student Course Add Successfully');
    }

    public function viewstudentcourse(){
        $studentcourse = StudentCourse::all();
        return view('admin.view-student-course',compact('studentcourse'));
    }

    public function editstudentcourse($course_id){
        $courses = Course::all();
        $studentcourse = StudentCourse::find($course_id);
        $trainer = Trainer::all();
        return view('admin/edit-student-course',compact('studentcourse','courses','trainer'));                   
    }

    public function updatestudentcourse(Request $request,$course_id){

        $studentcourse = StudentCourse::find($course_id);

        $request->validate([
            "chapter_title"=>"required",
            "c_id"=>"required",
            "c_trainer_name"=>"required",
            "c_description"=>"required",
        ],[
            'chapter_title.required' => 'Chapter Title Can not be Empty',      
            'c_description.required' => 'Chapter Description Can not be Empty',      
            'c_file.required' => 'Chapter Video Can not be Empty',      
        ]);

        $data=[
            "chapter_title" => $request->chapter_title,
            "c_id" => $request->c_id,
            "c_trainer_name" => $request->c_trainer_name,
            "c_description" => $request->c_description,
        ];

        if ($request->hasFile('c_file')) {
            $data['c_file'] = $request->file('c_file')->store('studentcourse','public');
        }

        $studentcourse->update($data);

        return redirect('admin/view-student-course')->with('msg','Student Course Updated Successfully');
    }

    public function deletestudentcourse($course_id){
        $studentcourse = StudentCourse::findOrFail($course_id);
        $studentcourse->delete();
        return redirect('admin/view-student-course')->with('msg','Student Course Deleted Successfully');
    }
}

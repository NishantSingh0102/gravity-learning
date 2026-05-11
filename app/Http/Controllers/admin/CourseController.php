<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Trainer;

class CourseController extends Controller
{
    public function addcourse(){
        $trainer = Trainer::all();
        return view('admin/add-course',compact('trainer'));
    }

    public function createcourse(Request $request){
        $request->validate([
            "c_name" => "required",
            "c_t_name" => "required",
            "c_duration" => "required",
            "c_price" => "required|numeric",
            "c_description" => "required",
            "c_image" => "required|image",
        ],[
            'c_name.required' => 'Course Name Can not be Empty',
            'c_t_name.required' => 'Course Trainer Can not be Empty',
            'c_duration.required' => 'Course Duration Can not be Empty',
            'c_price.required' => 'Course Price Can not be Empty',
            'c_price.numeric' => 'Course Price Can Only Numeric',
            'c_description.required' => 'Course Description Can Not be Empty',
            'c_image.required' => 'Course Image Can Not be Empty',
            'c_image.image' => 'Course Image Only In Image File',
        ]);

        Course::create([
            "c_name" => $request->c_name,
            "c_t_name" => $request->c_t_name,
            "c_duration" => $request->c_duration,
            "c_price" => $request->c_price,
            "c_description" => $request->c_description,
            "c_image" => $request->file('c_image')->store('course','public'),
        ]);
        return redirect('admin/view-course')->with('msg','Add Course Successfully');
    }

    public function viewcourse(){
        $courses = Course::all(); 
        return view('admin/view-course', compact('courses'));
    }

    public function editcourse($c_id){
        $trainer = Trainer::all();
        $course = Course::findOrFail($c_id);
        return view('admin/edit-course',compact('course','trainer'));
    }

    // public function updatecourse(Request $request,$c_id){
    //     $courses = Course::find($c_id);

    //     $request->validate([
    //        "c_name" => "required",
    //         "c_t_name" => "required",
    //         "c_duration" => "required",
    //         "c_price" => "required",
    //         "c_description" => "required",
    //         "c_image" => "nullable|image",
    //     ]);
    //     
    //     $courses->update([
    //         "c_name" => $request->c_name,
    //         "c_t_name" => $request->c_t_name,
    //         "c_duration" => $request->c_duration,
    //         "c_price" => $request->c_price,
    //         "c_description" => $request->c_description,
    //     ]); 
    //       if ($request->hasFile('c_image')) {
    //         $image = $request->file('c_image')->store('course', 'public');
    //     }
    //     return redirect('admin/view-course')->with('msg','Update Course Successfully');
    // }

    public function updatecourse(Request $request,$c_id){
        $courses = Course::findOrFail($c_id);


        $request->validate([
            "c_name" => "required",
            "c_t_name" => "required",
            "c_duration" => "required",
            "c_price" => "required|numeric",
            "c_description" => "required",
            "c_image" => "nullable|image",
    ],[
        'c_name.required' => 'Course Name Can not be Empty',
        'c_duration.required' => 'Course Duration Can not be Empty',
        'c_price.required' => 'Course Price Can not be Empty',
        'c_price.numeric' => 'Course Price Can Only Numeric',
        'c_description.required' => 'Course Description Can Not be Empty',
        'c_image.required' => 'Course Image Can Not be Empty',
        'c_image.image' => 'Course Image Only In Image File',
       
    ]);

    $data = [
        "c_name" => $request->c_name,
        "c_t_name" => $request->c_t_name,
        "c_duration" => $request->c_duration,
        "c_price" => $request->c_price,
        "c_description" => $request->c_description,
    ];

    // only update image if uploaded
    if ($request->hasFile('c_image')) {
        $data['c_image'] = $request->file('c_image')->store('course','public');
    }

    $courses->update($data);

    return redirect('admin/view-course')->with('msg','Course Updated Successfully');
    }

    public function deletecourse($c_id){
        $courses = Course::findOrFail($c_id);
        $courses->delete();
        return redirect('admin/view-course')->with('msg','Course Deleted Successfully');
    }

}

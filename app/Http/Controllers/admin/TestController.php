<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Choose;
use App\Models\Course;
use App\Models\Test;


class TestController extends Controller
{
    public function addtest(){
        $courses = Course::all();
        return view('admin/add-test',compact('courses'));
    }
    public function createtest(Request $request){
        $request->validate([
            "t_title" => "required",
            "c_id" => "required",
            "t_t_mark" => "required",
            "t_date" => "required",
            "t_time" => "required",
            "t_link" => "required",
            "t_description"=> "required",
        ],[
            't_title.required' => 'Test Title Can not be Empty',
            't_t_mark.required' => 'Test Total Marks Can not be Empty',
            't_date.required' => 'Test Date Can not be Empty',
            't_time.required' => 'Test Time Can not be Empty',
            't_link.required' => 'Test Link Can not be Empty',
            't_description.required' => 'Test Description Can not be Empty',
        ]);
        Test::create([
            "t_title" => $request->t_title,
            "c_id" => $request->c_id,
            "t_t_mark" => $request->t_t_mark,
            "t_date" => $request->t_date,
            "t_time" => $request->t_time,
            "t_link" => $request->t_link,
            "t_description" => $request->t_description,
        ]);
        return redirect("admin/add-test")->with('msg',"Test Add Successfully");
        
    }

    public function viewtest(){
        $tests = Test::all();
        return view('admin/view-test',compact('tests'));
    }

    public function edittest($t_id){
        $tests = test::find($t_id); 
        $courses = Course::all();
        return view('admin/edit-test',compact('tests','courses'));
    }

    public function updatetest(Request $request,$t_id){
        $tests = test::find($t_id);

        $request -> validate([
            "t_title" => "required",
            "c_id" => "required",
            "t_t_mark" => "required",
            "t_date" => "required",
            "t_time" => "required",
            "t_link" => "required",
            "t_description"=> "required",
        ]);

        $data=[
            "t_title" => $request->t_title,
            "c_id" => $request->c_id,
            "t_t_mark" => $request->t_t_mark,
            "t_date" => $request->t_date,
            "t_time" => $request->t_time,
            "t_link" => $request->t_link,
            "t_description" => $request->t_description,
        ];
        
        $tests->update($data);
            return redirect('admin/view-test')->with('msg','Test Updated Successfully');

    }

    public function deletetest($t_id){
        $tests = test::findOrFail($t_id);
        $tests->delete();
        return redirect('admin/view-test')->with('msg','Test Deleted Successfully');
    }





    public function choose(Request $request){
        return view('admin/add-choose');
    }
    public function choosecreate(Request $request){
        $request->validate([
            "c_title" => "required",
            "c_description" => "required",
            "c_image" => "required",
        ]);
        Choose::create([
            "c_title" => $request -> c_title,
            "c_description" => $request -> c_description,
            "c_image"=>$request->file('c_image')->store('Choose','public'),
        ]);
        return redirect('admin/add-choose')->with('msg','Add Course Successfully');
    }

    public function viewchoose(Request $request){
        $chooses = Choose::all(); 
        return view('admin/view-choose',compact('chooses'));
    }

    public function editchoose($c_id){
        $choose = Choose::findOrFail($c_id); 
        return view('admin.edit-choose', compact('choose'));
    }

    public function updatechoose(Request $request,$c_id){
        $choose = Choose::findOrFail($c_id);

        $request->validate([
            "c_title" => "required",
            "c_description" => "required",
            "c_image" => "nullable|image",
    ]);

    $data = [
        "c_title" => $request->c_title,
        "c_description" => $request->c_description,
    ];

    // only update image if uploaded
    if ($request->hasFile('c_image')) {
        $data['c_image'] = $request->file('c_image')->store('choose','public');
    }

    $choose->update($data);

    return redirect('admin/view-choose')->with('msg','Choose Updated Successfully');
    }

    public function deletechoose($c_id){
        $choose = Choose::findOrFail($c_id);
        $choose->delete();
        return redirect('admin/view-choose')->with('msg','Choose Deleted Successfully');
    }
}

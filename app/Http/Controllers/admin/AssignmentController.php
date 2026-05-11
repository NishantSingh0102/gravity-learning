<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;

class AssignmentController extends Controller
{
    public function addassignment(){
        $courses = Course::all();
        return view('admin/add-assignment',compact('courses'));
    }

    public function createassignment(Request $request){
       $request->validate([
            "a_title" => "required",
            "c_id" => "required",       
            "a_t_mark" => "required",
            "a_d_date" => "required",
            "a_description" => "required",
            "a_file" => "required",
        ]);
        Assignment::create([
            "a_title" => $request->a_title,
            "c_id" => $request->c_id,
            "a_t_mark" => $request->a_t_mark,
            "a_d_date" => $request->a_d_date,
            "a_description" => $request->a_description,
            "a_file" => $request->file('a_file')->store('assignments','public')
        ]);
        return redirect('admin/add-assignment')->with('msg','Add Assignment Successfuly');
    }

    public function viewassignment(Request $request){
        $assignments = Assignment::all();
        return view('admin/view-assignment',compact('assignments'));
    }

    public function editassignment($a_id){
        $courses = Course::all();
        $assignments = Assignment::find($a_id);
        return view('admin/edit-assignment',compact('assignments','courses'));                   
    }

    public function updateassignment(Request $request,$a_id){
        $assignments = Assignment::find($a_id);

        $request -> validate([
            "a_title" => "required",
            "c_id" => "required",
            "a_t_mark" => "required",
            "a_d_date" => "required",
            "a_description" => "required",
            "a_file" => "nullable|file",
        ]);

        $data=[
            "a_title" => $request->a_title,
            "c_id" => $request->c_id,
            "a_t_mark" => $request->a_t_mark,
            "a_d_date" => $request->a_d_date,
            "a_description" => $request->a_description,
        ];
        
        if ($request->hasFile('a_file')) {
            $data['a_file'] = $request->file('a_file')->store('assignments','public');
        }
        
        $assignments->update($data);
        return redirect('admin/view-assignment')->with('msg','Assignment Updated Successfully');

    }

    public function deleteassignment($a_id){
        $assignments = Assignment::findOrFail($a_id);
        $assignments->delete();
       return redirect('admin/view-assignment')->with('msg','Assignment Deleted Successfully');
    }
    

    // studen submit assignment
    public function studentassignment(){
        $submissions = AssignmentSubmission::with('student','assignment.course')->where('status','!=','deleted')->get();
        return view('admin.student-assignment',compact('submissions'));
    }

    public function deleteSubmission($id)
        {
            $submission = AssignmentSubmission::find($id);

            if(!$submission){
                return back()->with('msg','Submission not found');
            }

            $submission->update([
                'status' => 'deleted'
            ]);

            return back()->with('msg','Submission deleted successfully');
        }   
    
}

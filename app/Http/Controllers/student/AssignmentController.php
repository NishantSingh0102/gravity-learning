<?php
namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function assignment()
    {
        $studentId = session('studentId'); 

        $student = Student::find($studentId);

        if(!$student){
            return redirect('/student-login')->with('msg','Please login first');
        }

        // get student course ids
        $courseIds = Student::where('u_id',$student->u_id)->pluck('c_id');

        // get assignments with submissions of this student
        $assignments = Assignment::whereIn('c_id',$courseIds)
                        ->with(['submissions' => function($query) use ($student){
                            $query->where('s_id',$student->s_id);
                        }])
                        ->get();

        return view('student.assignment',compact('assignments','student'));
    }



    
public function submitAssignment(Request $request)
{
    $studentId = session('studentId');

    $student = Student::find($studentId);

    $request->validate([
        'a_id' => 'required',
        'file' => 'required|mimes:pdf,jpg,png|max:2048'
    ]);

    $submission = AssignmentSubmission::where('a_id',$request->a_id)
                    ->where('s_id',$student->s_id)
                    ->first();

    $filePath = $request->file('file')->store('assignments','public');

    if($submission){

        if(Storage::exists('public/'.$submission->as_file)){
            Storage::delete('public/'.$submission->as_file);
        }

        $submission->update([
            'as_file'=>$filePath,
            'status'=>'submitted'
        ]);

    }else{

        AssignmentSubmission::create([
            'a_id'=>$request->a_id,
            's_id'=>$student->s_id,
            'as_file'=>$filePath,
            'status'=>'submitted'
        ]);
    }

    return back()->with('msg','Assignment submitted successfully');
}
}
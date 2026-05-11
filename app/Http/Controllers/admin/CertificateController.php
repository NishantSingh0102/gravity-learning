<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Certificate;

class CertificateController extends Controller
{

    public function create()
    {
        $courses = Course::all();
        return view('admin.add-certificate',compact('courses'));
    }

    public function store(Request $request){
        Certificate::create([
            'c_id' => $request->c_id
        ]);
        return back()->with('msg','Certificate Generated');
    }

    public function view(){
        $certificate = Certificate::all();
        return view('admin/view-certificate',compact('certificate'));
    }


    public function delete($certi_id){
        $certificate = Certificate::findOrFail($certi_id);
        $certificate->delete();
        return redirect('admin/view-certificate')->with('msg','Certificate Deleted Successfully');
    }
}

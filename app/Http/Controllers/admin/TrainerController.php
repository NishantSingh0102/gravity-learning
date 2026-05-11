<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trainer;

class TrainerController extends Controller
{
    public function addtrainer(){
        return view('admin/add-trainer');
    }

    public function createtrainer(Request $request){
        $request->validate([
            "t_name" => "required",
            "t_number"=> "required",
            "t_email"=> "required",
            "t_description"=>"required",
        ]);
        Trainer::create([
            "t_name"=> $request->t_name,
            "t_number"=> $request->t_number,
            "t_email"=> $request->t_email,
            "t_description"=> $request->t_description,
        ]);
        return redirect('admin/add-trainer')->with('msg','Trainer Added Succefully');
    }

    public function viewtrainer(){
        $trainers = Trainer::all();
        return view('admin/view-trainer',compact('trainers'));
    }

    public function edittrainer($t_id){
        $trainer = Trainer::findorFail($t_id);
        return view('admin.edit-trainer',compact('trainer'));
    }

    public function updatetrainer(Request $request,$t_id){
        $trainer = Trainer::findOrFail($t_id);

        $request->validate([
            "t_name" => "required",
            "t_number"=> "required",
            "t_email"=> "required",
            "t_description"=>"required",
        ]);
        
        $data = ([
            "t_name"=> $request->t_name,
            "t_number"=> $request->t_number,
            "t_email"=> $request->t_email,
            "t_description"=> $request->t_description,
        ]);

        $trainer->update($data);
        return redirect('admin/view-trainer')->with('msg','Trainer Updated Successfully');

    }

    public function deletetrainer($t_id){
        $trainer = Trainer::findOrFail($t_id);
        $trainer->delete();
        return redirect('admin/view-trainer')->with('msg','Trainer Deleted Successfully');
    }
}

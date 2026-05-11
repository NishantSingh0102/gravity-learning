<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use Illuminate\Http\Request;

class HomeTrainerController extends Controller
{
    public function hometrainer(){
        $trainer = Trainer::all();
        return view('admin/add-hometrainer',compact('trainer'));
    }
}

<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login(){ 
        return view('admin.login'); 
    }

    public function logincreate(Request $request){
        if($request->username == "admin" && $request->password == "admin@123"){
            session([
                'adminLogin' => true
            ]);
            return redirect('/admin');
        }
        return redirect('/admin/login')->with('msg','Invalid Login');
    }
    
    public function logout()
    {
        session()->forget('adminLogin');
        return redirect('/admin/login');
    }
}

<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class AuthController extends Controller
{
    public function login()
    {
        return view('user.login');
    }

   public function loginUser(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'password' => 'required'
        ]);

        if(Auth::attempt([
            'phone' => $request->phone,
            'password' => $request->password
        ]))
        {
            return redirect('/');
        }
        else
        {
            return redirect('/user/login')->with('msg','Invalid Login Details');
        }
    }

    public function registerUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'password' => bcrypt($request->password),
        ]);

        return redirect('/user/login')->with('msg','Register Successfully');
    }

   public function logout(){
        Auth::logout();
        return redirect('/user/login')->with('msg','Logout Successfully');
    }
}
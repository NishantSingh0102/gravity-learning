<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;

class LoginController extends Controller
{
    public function login() {
        return view('user.login');
    }

    public function register() {
        return view('user.register');
    }


    
}
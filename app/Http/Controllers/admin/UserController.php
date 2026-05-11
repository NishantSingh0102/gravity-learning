<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; 


class UserController extends Controller
{    
    public function usersList() {
        $users = User::all(); 
        return view('admin/user', compact('users'));
    }

    public function userdelete($s_id){
        $user = User::findOrFail($s_id);
        $user->delete();
        return redirect('admin/user')->with('msg', 'User Deleted Successfully');
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if(!session()->has('adminLogin')){
            return redirect('/admin/login')->with('msg',"Please Login First"); 
        }

        return $next($request);
    }
}
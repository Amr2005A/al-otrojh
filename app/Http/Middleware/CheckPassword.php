<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPassword
{
    public function handle(Request $request, Closure $next)
    {
        if(!session('logged_in')){
            return redirect()->route('login');
        }
        return $next($request);
    }
}

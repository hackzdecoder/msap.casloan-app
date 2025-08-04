<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use Auth, Response;

class Admin
{
    
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */

    public function handle(Request $request, Closure $next) {

        if (Auth::user()->user_type == 'admin') {

            return $next($request);

        }

        return redirect()->route('dashboard');

    }

}

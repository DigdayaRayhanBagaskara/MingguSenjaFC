<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
class Ismember
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(Auth::user()->aktivasi =='Y' ){
            if(Auth::user()->level =='admin'){
                return redirect('/admin');
            }
            return $next($request);
        }
            return redirect('/lobby')->with('status','Maaf akun anda belum di aktivasi oleh admin!');
    }
}

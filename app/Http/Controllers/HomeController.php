<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function lobby(User $user){
        if(Auth::user()->aktivasi == 'Y'){
            return redirect('/admin');
        }else{
            $user = User::where('id_users', Auth::user()->id_users);
            return view('auth.lobby', compact('user'))->with('status', 'Maaf akun anda belum diaktivasi oleh admin!');
        }
    }
}

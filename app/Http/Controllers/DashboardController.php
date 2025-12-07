<?php

namespace App\Http\Controllers;

use App\JadwalFunFootball;
use App\Scorer;
use App\TeamPosisi;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }
    public function login(JadwalFunFootball $jadwalFunFootball){
        $jumlah = JadwalFunFootball::count();
        if($jumlah == null){
            $jumlah = JadwalFunFootball::count();
            return view('auth.login', compact('jumlah'));
        }else{
        $jadwalFunFootball = JadwalFunFootball::where('tanggal', '>=', date('Y-m-d'))->orderBy('tanggal','asc')->first();
        $jadwal = JadwalFunFootball::where('tanggal', '>=', date('Y-m-d'))->orderBy('id_pertandingan', 'desc')->get();
        $scorer1 = Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_1)->orderBy('menit', 'asc')->get();
        $scorer2 = Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_2)->orderBy('menit', 'asc')->get();

        $top_scorer = Scorer::select('username')->groupBy('username')->orderByRaw('COUNT(*) DESC')->limit(1)->first();
        $total_topscorer = Scorer::select('username')->groupBy('username')->orderByRaw('COUNT(*) DESC')->limit(1)->count();
        $topscorer = User::where('username', $top_scorer->username)->first();

        $total_score1 =   Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_1)->count();
        $total_score2 =   Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_2)->count();
        return view('auth.login', compact('jadwalFunFootball', 'jadwal','jumlah', 'scorer1','scorer2','total_score1','total_score2','top_scorer','topscorer','total_topscorer'));
        }
    }
    public function ajaxget(Request $request){
        $jadwalFunFootball = JadwalFunFootball::where('id_pertandingan', $request->id_pertandingan)->get();
        $jumlah = JadwalFunFootball::count();
        if($jumlah == null){
            $jumlah = JadwalFunFootball::count();
            return view('auth.login', compact('jumlah'));
        }else{
        $jadwalFunFootball = JadwalFunFootball::where('id_pertandingan', $request->id_pertandingan)->get();
        $jadwal = JadwalFunFootball::where('tanggal', '>=', date('Y-m-d'))->orderBy('id_pertandingan', 'desc')->get();
        $scorer1 = Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_1)->orderBy('menit', 'asc')->get();
        $scorer2 = Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_2)->orderBy('menit', 'asc')->get();

        $top_scorer = Scorer::select('username')->groupBy('username')->orderByRaw('COUNT(*) DESC')->limit(1)->first();
        $total_topscorer = Scorer::select('username')->groupBy('username')->orderByRaw('COUNT(*) DESC')->limit(1)->count();
        $topscorer = User::where('username', $top_scorer->username)->first();

        $total_score1 =   Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_1)->count();
        $total_score2 =   Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_2)->count();
        return view('auth.ajaxlogin', compact('jadwalFunFootball', 'jadwal','jumlah', 'scorer1','scorer2','total_score1','total_score2','top_scorer','topscorer','total_topscorer'));
        }
    }
}

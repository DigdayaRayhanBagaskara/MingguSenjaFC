<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\JadwalFunFootball;
use Illuminate\Http\Request;
use App\Scorer;

class DashboardController extends Controller
{
    public function dashboard(){
        $jumlah = JadwalFunFootball::count();
        if($jumlah == null){
            $jumlah = JadwalFunFootball::count();
            return view('pages.admin.dashboard', compact('jumlah'));
        }else{
        $jumlah = JadwalFunFootball::count();
        $jadwalFunFootball = JadwalFunFootball::where('tanggal', '>=', date('Y-m-d'))->orderBy('tanggal','asc')->first();
        $jadwal = JadwalFunFootball::where('tanggal', '>=', date('Y-m-d'))->orderBy('id_pertandingan', 'desc')->get();
        $scorer1 = Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_1)->orderBy('menit', 'asc')->get();
        $scorer2 = Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_2)->orderBy('menit', 'asc')->get();

        $total_score1 =   Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_1)->count();
        $total_score2 =   Scorer::where('id_pertandingan', $jadwalFunFootball->id_pertandingan)->where('nama_team', $jadwalFunFootball->nama_team_2)->count();
        return view('pages.admin.dashboard', compact('jadwalFunFootball', 'jadwal','jumlah','scorer1','scorer2','total_score1','total_score2'));
        }
    }
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function ajaxget(Request $request){
        $jadwalFunFootball = JadwalFunFootball::where('id_pertandingan', $request->id)->get();
        return view('pages.admin.jadwal_funfootball.ajaxjadwalfunfootball', compact('jadwalFunFootball'));
    }
}

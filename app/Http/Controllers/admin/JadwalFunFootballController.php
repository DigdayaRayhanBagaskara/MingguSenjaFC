<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\JadwalFunFootball;
use Illuminate\Http\Request;
use App\DataTeam;
use App\DataLapangan;
use App\DataWaktu;
use App\DataWasit;
use App\Scorer;
use App\TeamPosisi;
use PDF;

class JadwalFunFootballController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dataTeam = DataTeam::all();
        $dataLapangan = DataLapangan::all();
        $dataWaktu = DataWaktu::all();
        $dataWasit = DataWasit::all();
        $jadwalFunFootball = JadwalFunFootball::orderBy('created_at', 'desc')->get();
        return view('pages.admin.jadwal_funfootball.index', compact('jadwalFunFootball','dataTeam','dataLapangan','dataWaktu','dataWasit'));
    }

    public function team_posisi()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'=>'required',
            'waktu'=>'required',
            'nama_lapangan'=>'required',
            'nama_team_1'=>'required',
            'nama_team_2'=>'required',
            'durasi_pertandingan'=>'required',
            'nama_wasit'=>'required',
        ]);
        
        $data = $request->all();
        $data['id_team_posisi'] = rand();
        $data['waktu_babak1'] = $request->waktu;
        $time = strtotime($request->waktu);
        $istirahat = $request->durasi_pertandingan + 30;
        $endTime = date("H:i",strtotime('+'.$istirahat.' minutes',$time));
        $data['waktu_babak2'] = $endTime;
        $data['status_babak1'] = 'belum';
        $data['status_babak2'] = 'belum';
        JadwalFunFootball::create($data);

        TeamPosisi::create(['id_team_posisi'=>$data['id_team_posisi']]);
        
        return redirect('/admin/jadwal_funfootball')->with('status', 'Data berhasil ditambahkan!'); 

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\JadwalFunFootball  $jadwalFunFootball
     * @return \Illuminate\Http\Response
     */
    public function read(TeamPosisi $teamPosisi)
    {
        $scorer1 = Scorer::where('id_pertandingan', $teamPosisi->jadwal->id_pertandingan)->where('nama_team', $teamPosisi->jadwal->nama_team_1)->orderBy('menit', 'asc')->get();
        $scorer2 = Scorer::where('id_pertandingan', $teamPosisi->jadwal->id_pertandingan)->where('nama_team', $teamPosisi->jadwal->nama_team_2)->orderBy('menit', 'asc')->get();

        $total_score1 =   Scorer::where('id_pertandingan', $teamPosisi->jadwal->id_pertandingan)->where('nama_team', $teamPosisi->jadwal->nama_team_1)->count();
        $total_score2 =   Scorer::where('id_pertandingan', $teamPosisi->jadwal->id_pertandingan)->where('nama_team', $teamPosisi->jadwal->nama_team_2)->count();

        return view('pages.admin.jadwal_funfootball.team_posisi', compact('teamPosisi', 'scorer1','scorer2', 'total_score1','total_score2'));
    }

    /** 
     * Show the form for editing the specified resource.
     *
     * @param  \App\JadwalFunFootball  $jadwalFunFootball
     * @return \Illuminate\Http\Response
     */
    public function edit(JadwalFunFootball $jadwalFunFootball)
    {
        $dataTeam = DataTeam::all();
        $dataLapangan = DataLapangan::all();
        $dataWaktu = DataWaktu::all();
        $dataWasit = DataWasit::all();
        return view('pages.admin.jadwal_funfootball.edit', compact('jadwalFunFootball','dataTeam','dataLapangan','dataWaktu','dataWasit'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\JadwalFunFootball  $jadwalFunFootball
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, JadwalFunFootball $jadwalFunFootball)
    {
        //
    }

    public function kick_off(Request $request, JadwalFunFootball $jadwalFunFootball)
    {
        if($request->kick_off1){
            if($request->start){
                JadwalFunFootball::find($request->id_pertandingan)->update(['status_babak1'=> 'sedang']);
                JadwalFunFootball::find($request->id_pertandingan)->update(['status_pertandingan'=> 'sedang']);
                return redirect('/admin/jadwal_funfootball')->with('status', 'Kick Off babak 1 dimulai dan status babak 1 sedang berlangsung');
            }elseif($request->cancel){
                JadwalFunFootball::find($request->id_pertandingan)->update(['status_babak1'=> 'belum']);
                JadwalFunFootball::find($request->id_pertandingan)->update(['status_pertandingan'=> 'belum']);
                return redirect('/admin/jadwal_funfootball')->with('danger', 'Kick Off babak 1 dibatalkan dan status babak 1 belum berlangsung');
            }elseif($request->end){
                JadwalFunFootball::find($request->id_pertandingan)->update(['status_babak1'=> 'sudah']);
                return redirect('/admin/jadwal_funfootball')->with('status', 'Kick Off babak 1 diselesaikan dan status babak 1 sudah berlangsung');
            }
        }elseif($request->kick_off2){
            if($request->status_babak1 == 'sudah'){
                if($request->start){
                    JadwalFunFootball::find($request->id_pertandingan)->update(['status_babak2'=> 'sedang']);
                    return redirect('/admin/jadwal_funfootball')->with('status', 'Kick Off babak 2 dimulai dan status babak 2 sedang berlangsung');
                }elseif($request->cancel){
                    JadwalFunFootball::find($request->id_pertandingan)->update(['status_babak2'=> 'belum']);
                    return redirect('/admin/jadwal_funfootball')->with('danger', 'Kick Off babak 2 dibatalkan dan status babak 2 belum berlangsung');
                }elseif($request->end){
                    JadwalFunFootball::find($request->id_pertandingan)->update(['status_babak2'=> 'sudah']);
                    JadwalFunFootball::find($request->id_pertandingan)->update(['status_pertandingan'=> 'sudah']);
                    return redirect('/admin/jadwal_funfootball')->with('status', 'Kick Off babak 2 diselesaikan dan status babak 2 sudah berlangsung');
                }
            }else{
                return redirect('/admin/jadwal_funfootball')->with('danger', 'Kick Off babak 1 belum berlangsung');
            }
        }
        return 'hai';
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\JadwalFunFootball  $jadwalFunFootball
     * @return \Illuminate\Http\Response
     */
    public function destroy(JadwalFunFootball $jadwalFunFootball)
    {
        JadwalFunFootball::destroy($jadwalFunFootball->id_pertandingan);
        return redirect('admin/jadwal_funfootball')->with('status', 'Data berhasil dihapus!');
    }
    public function cetak(JadwalFunFootball $jadwalFunFootball)
    {
        $jadwalFunFootball = JadwalFunFootball::all();
        $pdf = PDF::loadView('pages.admin.jadwal_funfootball.cetak', compact('jadwalFunFootball'))->setPaper('A3', 'Landscape');
        return $pdf->stream('JadwalFunFootball.pdf');
    }

    public function ajaxget(Request $request){
        $jadwalFunFootball = JadwalFunFootball::where('tanggal', $request->tanggal)->where('status_pertandingan', $request->status)->get();
        return view('pages.admin.jadwal_funfootball.ajaxjadwalfunfootball', compact('jadwalFunFootball'));
    }
}

<?php

namespace App\Http\Controllers\member;

use App\Http\Controllers\Controller;
use App\JadwalFunFootball;
use App\TeamPosisi;
use Illuminate\Http\Request;
use App\Posisi;
use App\User;
use Illuminate\Support\Facades\Auth;
use App\Scorer;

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
        $jadwalFunFootball = JadwalFunFootball::where('tanggal', '>=', date('Y-m-d'))->orderBy('id_pertandingan', 'desc')->get();
        return view('pages.user.jadwal_funfootball.index', compact('jadwalFunFootball'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }
    

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function read(TeamPosisi $teamPosisi)
    {
        
    }

    public function history(JadwalFunFootball $jadwalFunFootball)
    {
        $jadwalFunFootball = JadwalFunFootball::where('status_pertandingan', 'sudah')->orderBy('id_pertandingan', 'desc')->get();
        
        $scorer1 = Scorer::orderBy('menit', 'asc')->get();
        $scorer2 = Scorer::orderBy('menit', 'asc')->get();

        $jadwal = JadwalFunFootball::where('status_pertandingan', 'sudah')->get();
        $total_score1 = JadwalFunFootball::where('status_pertandingan', 'sudah')->get();
        return view('pages.user.history_pertandingan.index', compact('jadwalFunFootball','scorer1','scorer2','total_score1'));
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(TeamPosisi $teamPosisi)
    {
        if($teamPosisi->jadwal->lapangan->jenis_token == 'gold'){
                $jadwalFunFootball = JadwalFunFootball::where('id_team_posisi', $teamPosisi->id_team_posisi)->get();
                $p1 = Posisi::where('id_posisi', '1')->get();
                $p2 = Posisi::where('id_posisi', '2')->get();
                $p3 = Posisi::where('id_posisi', '3')->get();
                $p4 = Posisi::where('id_posisi', '4')->get();
                $p5 = Posisi::where('id_posisi', '5')->get();
                $p6 = Posisi::where('id_posisi', '6')->get();
                $p7 = Posisi::where('id_posisi', '7')->get();
                $p8 = Posisi::where('id_posisi', '8')->get();
                $p9 = Posisi::where('id_posisi', '9')->get();
                $p10 = Posisi::where('id_posisi', '10')->get();
                $p11 = Posisi::where('id_posisi', '11')->get();
                $team_1 = $teamPosisi->jadwal->nama_team_1;
                $team_2 = $teamPosisi->jadwal->nama_team_2;
                $token = $teamPosisi->jadwal->lapangan->jenis_token;
                $tanggal = \Carbon\Carbon::create($teamPosisi->jadwal->tanggal)->format('d/m/Y'); 
                $waktu = \Carbon\Carbon::create($teamPosisi->jadwal->waktu)->format('H:i'); 
                return view('pages.user.jadwal_funfootball.team_posisi', compact('teamPosisi', 'jadwalFunFootball', 'team_1','team_2', 'p1','p2','p3','p4','p5','p6','p7','p8','p9','p10','p11', 'tanggal', 'waktu'));
        }else{
                $jadwalFunFootball = JadwalFunFootball::where('id_team_posisi', $teamPosisi->id_team_posisi)->get();
                $p1 = Posisi::where('id_posisi', '1')->get();
                $p2 = Posisi::where('id_posisi', '2')->get();
                $p3 = Posisi::where('id_posisi', '3')->get();
                $p4 = Posisi::where('id_posisi', '4')->get();
                $p5 = Posisi::where('id_posisi', '5')->get();
                $p6 = Posisi::where('id_posisi', '6')->get();
                $p7 = Posisi::where('id_posisi', '7')->get();
                $p8 = Posisi::where('id_posisi', '8')->get();
                $p9 = Posisi::where('id_posisi', '9')->get();
                $p10 = Posisi::where('id_posisi', '10')->get();
                $p11 = Posisi::where('id_posisi', '11')->get();
                $team_1 = $teamPosisi->jadwal->nama_team_1;
                $team_2 = $teamPosisi->jadwal->nama_team_2;
                $token = $teamPosisi->jadwal->lapangan->jenis_token;
                $tanggal = \Carbon\Carbon::create($teamPosisi->jadwal->tanggal)->format('d/m/Y'); 
                $waktu = \Carbon\Carbon::create($teamPosisi->jadwal->waktu)->format('H:i'); 
                return view('pages.user.jadwal_funfootball.team_posisi', compact('teamPosisi', 'jadwalFunFootball', 'team_1','team_2', 'p1','p2','p3','p4','p5','p6','p7','p8','p9','p10','p11', 'tanggal', 'waktu'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TeamPosisi $teamPosisi)
    {
        if($teamPosisi->jadwal->lapangan->jenis_token == 'Gold'){            
            if(Auth::user()->gold > 0){
                if($request->team1_p001){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p001'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
    
                }elseif($request->team1_p002){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p002'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p003){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p003'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p004){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p004'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p005){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p005'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p006){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p006'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p007){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p007'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p008){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p008'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p009){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p009'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p010){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p010'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p011){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p011'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p001){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p001'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p002){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p002'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p003){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p003'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p004){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p004'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p005){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p005'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p006){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p006'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p007){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p007'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p008){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p008'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p009){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p009'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p010){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p010'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p011){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p011'=>$data['username']]);
    
                    $data['gold'] = $request->gold - '1';
                    User::where('username', $request->username)->update(['gold'=>$data['gold']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }
            }else{
                return redirect('/member/jadwal_funfootball')->with('danger', 'Mohon maaf, anda tidak memiliki Token gold untuk memilih posisi! Mohon periksa kembali token anda!');
            }
        }elseif($request->jenis_token == 'Silver'){
            if(Auth::user()->silver > 0){
                if($request->team1_p001){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p001'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
    
                }elseif($request->team1_p002){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p002'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p003){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p003'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p004){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p004'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p005){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p005'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p006){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p006'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p007){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p007'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p008){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p008'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p009){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p009'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p010){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p010'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team1_p011){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team1_p011'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p001){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p001'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p002){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p002'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p003){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p003'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p004){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p004'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p005){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p005'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p006){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p006'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p007){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p007'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p008){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p008'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p009){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p009'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p010){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p010'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }elseif($request->team2_p011){
                    $data = $request->all();
                    TeamPosisi::find($teamPosisi->id_team_posisi)->update(['team2_p011'=>$data['username']]);
    
                    $data['silver'] = $request->silver - '1';
                    User::where('username', $request->username)->update(['silver'=>$data['silver']]);
                    return redirect('/member/jadwal_funfootball')->with('status', 'Posisi anda telah dipilih!');
                
                }
            }else{
                return redirect('/member/jadwal_funfootball')->with('danger', 'Mohon maaf, anda tidak memiliki Token silver untuk memilih posisi! Mohon periksa kembali token anda!');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}

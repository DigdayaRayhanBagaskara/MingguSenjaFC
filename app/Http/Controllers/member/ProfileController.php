<?php

namespace App\Http\Controllers\member;

use App\Http\Controllers\Controller;
use App\JadwalFunFootball;
use App\TeamPosisi;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $teamPosisi = TeamPosisi::where('team1_p001', Auth::user()->username)->
                                orwhere('team1_p002', Auth::user()->username)->
                                orwhere('team1_p003', Auth::user()->username)->
                                orwhere('team1_p004', Auth::user()->username)->
                                orwhere('team1_p005', Auth::user()->username)->
                                orwhere('team1_p006', Auth::user()->username)->
                                orwhere('team1_p007', Auth::user()->username)->
                                orwhere('team1_p008', Auth::user()->username)->
                                orwhere('team1_p009', Auth::user()->username)->
                                orwhere('team1_p010', Auth::user()->username)->
                                orwhere('team1_p011', Auth::user()->username)->
                                orwhere('team2_p001', Auth::user()->username)->
                                orwhere('team2_p002', Auth::user()->username)->
                                orwhere('team2_p003', Auth::user()->username)->
                                orwhere('team2_p004', Auth::user()->username)->
                                orwhere('team2_p005', Auth::user()->username)->
                                orwhere('team2_p006', Auth::user()->username)->
                                orwhere('team2_p007', Auth::user()->username)->
                                orwhere('team2_p008', Auth::user()->username)->
                                orwhere('team2_p009', Auth::user()->username)->
                                orwhere('team2_p010', Auth::user()->username)->
                                orwhere('team2_p011', Auth::user()->username)->
        get('id_team_posisi');
        $data = [];
        foreach($teamPosisi as $row){
            $history = JadwalFunFootball::where('id_team_posisi', $row->id_team_posisi)->get();
            $data[] = $history;
        }
        return view('pages/user/profile', compact('data'));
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
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'=>'required',
            'tempat_lahir'=>'required',
            'tanggal_lahir'=>'required',
            'alamat'=>'required',
            'no_whatsapp'=>'required',
            'email'=>'required',
            'foto'=>'mimes:jpg,jpeg,png|image',
        ]);

        if($request->foto == null){
            
            if(isset($request->retype_password)){
                $request->validate([
                    'retype_password'=>'min:8'
                ]);
                if($request->retype_password != $request->confirm_retype_password ){
                    return redirect('/member/profile_member')->with('danger', 'Confirm Retype-Password Tidak Sesuai!');
                }else{
                    $data = $request->all();
                    $data['password'] = Hash::make($request->retype_password);
                    $data['foto']=Auth::user()->foto;
                    User::find(Auth::user()->id_users)->update($data);
                    return redirect('/member/profile_member')->with('status', 'Data berhasil diubah!');
                }
            }

            $data = $request->all();
            $data['foto']=Auth::user()->foto;
            User::find(Auth::user()->id_users)->update($data);
            return redirect('/member/profile_member')->with('status', 'Data berhasil diubah!');
            
        }

        if(isset($request->retype_password)){
            $request->validate([
                'retype_password'=>'min:8'
            ]);
            if($request->retype_password != $request->confirm_retype_password ){
                return redirect('/member/profile_member')->with('danger', 'Confirm Retype-Password Tidak Sesuai!');
            }else{
                $data = $request->all();
                $data['password'] = Hash::make($request->retype_password);
                Storage::delete(($user->foto));;
                $data['foto']=$request->file('foto')->store('assets/data_profile', 'public');
                User::find(Auth::user()->id_users)->update($data);
                return redirect('/member/profile_member')->with('status', 'Data berhasil diubah!');
            }
        }
        
        $data = $request->all();
        Storage::delete(($user->foto));;
        $data['foto']=$request->file('foto')->store('assets/data_profile', 'public');
        User::find(Auth::user()->id_users)->update($data);
        return redirect('/member/profile_member')->with('status', 'Data berhasil diubah!');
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

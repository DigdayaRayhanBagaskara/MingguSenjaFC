<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\User;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PDF;

class DataAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = User::where('level', 'admin')->orderBy('created_at', 'desc')->get();
        return view('pages.admin.data_master.data_admin.index', compact('user'));
        
    }
    public function __construct()
    {
        $this->middleware('auth');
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
        $request->validate([
            'name'=>'required',
            'no_whatsapp'=>'required',
            'email'=>'required',
            'username'=>'required',
            'password'=>'required',
            'confirm_password'=>'required',
            'foto'=>'required|mimes:jpg,jpeg,png|image'
        ]);
        $data = $request->all();
        User::create([
            'name' => $data['name'],
            'no_whatsapp' => $data['no_whatsapp'],
            'email' => $data['email'],
            'username' => $data['username'],
            'level' => 'admin',
            'foto' => ($data['foto'])->store('assets/data_profile', 'public'),
            'password' => Hash::make($data['password']),
        ]);
        return redirect('admin/data_admin')->with('status', 'Data berhasil ditambahkan!');
        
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
    public function edit(User $user)
    {
        return view('pages.admin.data_master.data_admin.edit', compact('user'));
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
                    return redirect('/admin/edit_dataadmin/'.$user->id_users)->with('danger', 'Confirm Retype-Password Tidak Sesuai!');
                }else{
                    $data = $request->all();
                    $data['password'] = Hash::make($request->retype_password);
                    $data['foto']= $user->foto;
                    User::find($user->id_users)->update($data);
                    return redirect('/admin/edit_dataadmin/'.$user->id_users)->with('status', 'Data berhasil diubah!');
                }
            }

            $data = $request->all();
            $data['foto']=$user->foto;
            User::find($user->id_users)->update($data);
            return redirect('/admin/edit_dataadmin/'.$user->id_users)->with('status', 'Data berhasil diubah!');
            
        }

        if(isset($request->retype_password)){
            $request->validate([
                'retype_password'=>'min:8'
            ]);
            if($request->retype_password != $request->confirm_retype_password ){
                return redirect('/admin/edit_dataadmin/'.$user->id_users)->with('danger', 'Confirm Retype-Password Tidak Sesuai!');
            }else{
                $data = $request->all();
                $data['password'] = Hash::make($request->retype_password);
                Storage::delete(($user->foto));;
                $data['foto']=$request->file('foto')->store('assets/data_profile', 'public');
                User::find($user->id_users)->update($data);
                return redirect('/admin/edit_dataadmin/'.$user->id_users)->with('status', 'Data berhasil diubah!');
            }
        }
        
        $data = $request->all();
        Storage::delete(($user->foto));;
        $data['foto']=$request->file('foto')->store('assets/data_profile', 'public');
        User::find($user->id_users)->update($data);
        return redirect('/admin/edit_dataadmin/'.$user->id_users)->with('status', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        if($user->id_users == '1'){
            return redirect('admin/data_admin')->with('danger', 'Data ADM001 tidak bisa dihapus!');
        }else{
            User::destroy($user->id_users);
            return redirect('admin/data_admin')->with('status', 'Data berhasil dihapus!');
        }
    }
    public function aktivasi(User $user, Request $request)
    {
        if($user->aktivasi == 'Y'){
            $data = $request->all();
            $data['aktivasi']= 'N';
            User::find($user->id_users)->update($data);
            return redirect('admin/data_admin')->with('status', 'Aktivasi Berhasil Diubah!');
        }elseif($user->aktivasi == 'N'){
            $data = $request->all();
            $data['aktivasi']= 'Y';
            User::find($user->id_users)->update($data);
            return redirect('admin/data_admin')->with('status', 'Aktivasi Berhasil Diubah!');
        }
    }
    public function cetak(User $user)
    {
        $user = User::where('level', 'admin')->orderBy('created_at','desc')->get();
        $pdf = PDF::loadView('pages.admin.data_master.data_admin.cetak', compact('user'))->setPaper('A3', 'Landscape');
        return $pdf->stream('DataAdmin.pdf');
    }
}

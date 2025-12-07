<?php

namespace App\Http\Controllers\member;

use App\Http\Controllers\Controller;
use App\PartisipasiMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Ramsey\Uuid\Type\Time;

class PartisipasiMemberController extends Controller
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
        $partisipasiMember = PartisipasiMember::where('username', Auth::user()->username)->orderBy('id_partisipasi', 'desc')->get();
        
        return view('pages.user.partisipasi_member.index', compact('partisipasiMember'));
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
    public function store(Request $request, PartisipasiMember $partisipasiMember)
    {
        $request->validate([
            'token'=>'required',
            'jumlah_token'=>'required',
            'nominal_pembayaran'=>'required',
        ]);
        
        $nominal_gold = $request->jumlah_token * 140000;
        $nominal_silver = $request->jumlah_token * 40000;

        if($request->token == 'gold'){
            if($request->nominal_pembayaran == $nominal_gold){
                $data = $request->all();
                $data['tanggal_partisipasi'] = date('Y-m-d');
                $data['hari_partisipasi'] = date('D');
                $data['waktu_partisipasi'] = date('h:i:s');
                $data['gold'] = $request['jumlah_token'];
                $data['silver'] = '0';
                $data['bukti_pembayaran']=$request->file('bukti_pembayaran')->store('assets/bukti_pembayaran', 'public');
                PartisipasiMember::create($data);
                return redirect('/member/partisipasi_member')->with('status', 'Permintaan sedang diproses!');
            }else{
                return redirect('/member/partisipasi_member')->with('danger', 'Nominal Pembayaran yang anda masukkan tidak sesuai dengan jumlah token! seharusnya nominal berjumlah Rp. '.$nominal_gold);
            }
        }else{
            if($request->nominal_pembayaran == $nominal_silver){
                $data = $request->all();
                $data['tanggal_partisipasi'] = date('Y-m-d');
                $data['hari_partisipasi'] = date('D');
                $data['waktu_partisipasi'] = date('H:i:s');
                $data['silver'] = $request['jumlah_token'];
                $data['gold'] = '0';
                $data['bukti_pembayaran']=$request->file('bukti_pembayaran')->store('assets/bukti_pembayaran', 'public');
                PartisipasiMember::create($data);
                return redirect('/member/partisipasi_member')->with('status', 'Permintaan sedang diproses!');
            }else{
                return redirect('/member/partisipasi_member')->with('danger', 'Nominal Pembayaran yang anda masukkan tidak sesuai dengan jumlah token! seharusnya nominal berjumlah Rp. '.$nominal_silver);
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\PartisipasiMember  $partisipasiMember
     * @return \Illuminate\Http\Response
     */
    public function show(PartisipasiMember $partisipasiMember)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\PartisipasiMember  $partisipasiMember
     * @return \Illuminate\Http\Response
     */
    public function edit(PartisipasiMember $partisipasiMember)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\PartisipasiMember  $partisipasiMember
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PartisipasiMember $partisipasiMember)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\PartisipasiMember  $partisipasiMember
     * @return \Illuminate\Http\Response
     */
    public function destroy(PartisipasiMember $partisipasiMember)
    {
        //
    }
}

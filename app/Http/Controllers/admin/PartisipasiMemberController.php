<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\PartisipasiMember;
use App\User;
use PDF;
use Illuminate\Http\Request;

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
        $partisipasiMember = PartisipasiMember::orderBy('id_partisipasi','desc')->get();
        $total_pendaftaran = PartisipasiMember::count();
        $sudah_konfirmasi = PartisipasiMember::where('status_pembayaran','diterima')->count();
        $tidak_konfirmasi = PartisipasiMember::where('status_pembayaran','ditolak')->count();
        $belum_konfirmasi = PartisipasiMember::where('status_pembayaran','diproses')->count();

        $total = PartisipasiMember::sum('nominal_pembayaran');
        $diterima = PartisipasiMember::where('status_pembayaran', 'diterima')->sum('nominal_pembayaran');
        $ditolak = PartisipasiMember::where('status_pembayaran', 'ditolak')->sum('nominal_pembayaran');
        $diproses = PartisipasiMember::where('status_pembayaran', 'diproses')->sum('nominal_pembayaran');

        
        return view('pages.admin.partisipasi_member.index', compact('partisipasiMember','total_pendaftaran', 'diterima','ditolak','diproses','total','sudah_konfirmasi','tidak_konfirmasi','belum_konfirmasi'));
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
        if($request->ya){
            $data = $request->all();
            $data['status_pembayaran'] = 'diterima';
            
            PartisipasiMember::find($request->id_partisipasi)->update($data);
            
            $data['gold'] = $partisipasiMember->user->gold + $partisipasiMember->gold ;
            $data['silver'] = $partisipasiMember->user->silver + $partisipasiMember->silver ;
            

            User::where('username', $request->username)->update(['gold'=>$data['gold'],'silver'=>$data['silver']]);
            return redirect('/admin/partisipasi_member')->with('status', 'Pembayaran telah dikonfirmasi!');
        }
        $data['status_pembayaran'] = 'ditolak';
        PartisipasiMember::find($request->id_partisipasi)->update($data);
        return redirect('/admin/partisipasi_member')->with('status', 'Pembayaran telah diditolak!');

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
    public function cetak(PartisipasiMember $partisipasiMember)
    {
        $partisipasiMember = PartisipasiMember::all();
        $pdf = PDF::loadView('pages.admin.partisipasi_member.cetak', compact('partisipasiMember'))->setPaper('A4', 'Landscape');
        return $pdf->stream('PartisipasiMember.pdf');
    }
    public function ajaxget(Request $request){
        $partisipasiMember = PartisipasiMember::where('tanggal_partisipasi', $request->tanggal)->where('status_pembayaran', $request->status)->get();
        return view('pages.admin.partisipasi_member.ajaxpartisipasi', compact('partisipasiMember'));
    }
    
}

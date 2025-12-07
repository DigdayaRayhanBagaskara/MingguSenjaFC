<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\JadwalFunFootball;
use App\Scorer;
use App\User;
use Illuminate\Http\Request;
use PDF;

class HistoryPertandinganController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $scorerr = Scorer::count();
        if($scorerr == null){
            $jadwalFunFootball = JadwalFunFootball::where('status_pertandingan', 'sudah')->orderBy('id_pertandingan', 'desc')->get();
            $scorer1 = Scorer::orderBy('menit', 'asc')->get();
            $scorer2 = Scorer::orderBy('menit', 'asc')->get();
    
            $jadwal = JadwalFunFootball::where('status_pertandingan', 'sudah')->get();
            $total_score1 = JadwalFunFootball::where('status_pertandingan', 'sudah')->get();
            return view('pages.admin.history_pertandingan.index', compact('jadwalFunFootball','scorer1','scorer2','total_score1'));

        }else{
            $top_scorer = Scorer::select('username')->groupBy('username')->orderByRaw('COUNT(*) DESC')->limit(1)->first();
            $total_scorer = Scorer::select('username')->groupBy('username')->orderByRaw('COUNT(*) DESC')->limit(1)->count();
            
            $jadwalFunFootball = JadwalFunFootball::where('status_pertandingan', 'sudah')->orderBy('id_pertandingan', 'desc')->get();
            $scorer1 = Scorer::orderBy('menit', 'asc')->get();
            $scorer2 = Scorer::orderBy('menit', 'asc')->get();
    
            $jadwal = JadwalFunFootball::where('status_pertandingan', 'sudah')->get();
            $total_score1 = JadwalFunFootball::where('status_pertandingan', 'sudah')->get();
            return view('pages.admin.history_pertandingan.index', compact('jadwalFunFootball','scorer1','scorer2','total_score1', 'top_scorer', 'total_scorer'));
        }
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
     * @param  \App\JadwalFunFootball  $jadwalFunFootball
     * @return \Illuminate\Http\Response
     */
    public function show(JadwalFunFootball $jadwalFunFootball)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\JadwalFunFootball  $jadwalFunFootball
     * @return \Illuminate\Http\Response
     */
    public function edit(JadwalFunFootball $jadwalFunFootball)
    {
        //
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\JadwalFunFootball  $jadwalFunFootball
     * @return \Illuminate\Http\Response
     */
    public function destroy(JadwalFunFootball $jadwalFunFootball)
    {
        //
    }
    public function cetak(JadwalFunFootball $jadwalFunFootball)
    {
        $jadwalFunFootball = JadwalFunFootball::where('status_pertandingan', 'sudah')->orderBy('id_pertandingan', 'desc')->get();
        $pdf = PDF::loadView('pages.admin.history_pertandingan.cetak', compact('jadwalFunFootball'))->setPaper('A3', 'Landscape');
        return $pdf->stream('JadwalFunFootball.pdf');
    }
}

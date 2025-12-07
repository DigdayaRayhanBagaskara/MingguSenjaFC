<?php

namespace App\Http\Controllers\admin;

use App\DataTeam;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataPosisi;
use App\Posisi;

class DataTeamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dataTeam = DataTeam::all();
        $dataPosisi = Posisi::all();
        return view('pages.admin.pengaturan.data_team.index', compact('dataTeam', 'dataPosisi'));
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
            'nama_team'=>'required'
        ]);

        $data= $request->all();
        DataTeam::create($data);
        return redirect('/admin/data_team')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\DataTeam  $dataTeam
     * @return \Illuminate\Http\Response
     */
    public function show(DataTeam $dataTeam)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\DataTeam  $dataTeam
     * @return \Illuminate\Http\Response
     */
    public function edit(DataTeam $dataTeam)
    {
        return view('pages.admin.pengaturan.data_team.edit', compact('dataTeam'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\DataTeam  $dataTeam
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DataTeam $dataTeam)
    {
        $request->validate([
            'nama_team'=>'required'
        ]);

        $data= $request->all();
        DataTeam::find($dataTeam->id_team)->update($data);
        return redirect('/admin/data_team')->with('status', 'Data Team berhasil diubah!');
    }

    public function posisi(Request $request, Posisi $posisi)
    {
        $request->validate([
            'keterangan'=>'required'
        ]);

        $data= $request->all();
        Posisi::find($posisi->id_posisi)->update($data);
        return redirect('/admin/data_team')->with('status', 'Data Posisi berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\DataTeam  $dataTeam
     * @return \Illuminate\Http\Response
     */
    public function destroy(DataTeam $dataTeam)
    {
        DataTeam::destroy($dataTeam->id_team);
        return redirect('admin/data_team')->with('status', 'Data berhasil dihapus!');
    }
}

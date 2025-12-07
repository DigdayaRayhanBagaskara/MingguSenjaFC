<?php

namespace App\Http\Controllers\admin;

use App\DataLapangan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DataLapanganController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dataLapangan = DataLapangan::all();
        return view('pages.admin.pengaturan.data_lapangan.index', compact('dataLapangan'));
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
            'nama_lapangan'=>'required',
            'jenis_token'=>'required'
        ]);

        $data= $request->all();
        DataLapangan::create($data);
        return redirect('/admin/data_lapangan')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\DataLapangan  $dataLapangan
     * @return \Illuminate\Http\Response
     */
    public function show(DataLapangan $dataLapangan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\DataLapangan  $dataLapangan
     * @return \Illuminate\Http\Response
     */
    public function edit(DataLapangan $dataLapangan)
    {
        return view('pages.admin.pengaturan.data_lapangan.edit', compact('dataLapangan'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\DataLapangan  $dataLapangan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DataLapangan $dataLapangan)
    {
        $request->validate([
            'nama_lapangan'=>'required',
            'jenis_token'=>'required'
        ]);

        $data= $request->all();
        DataLapangan::find($dataLapangan->id_lapangan)->update($data);
        return redirect('/admin/data_lapangan')->with('status', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\DataLapangan  $dataLapangan
     * @return \Illuminate\Http\Response
     */
    public function destroy(DataLapangan $dataLapangan)
    {
        DataLapangan::destroy($dataLapangan->id_lapangan);
        return redirect('admin/data_lapangan')->with('status', 'Data berhasil dihapus!');
    }
}

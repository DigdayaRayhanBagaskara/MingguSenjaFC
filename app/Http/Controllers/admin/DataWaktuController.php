<?php

namespace App\Http\Controllers\admin;

use App\DataWaktu;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DataWaktuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dataWaktu = DataWaktu::all();
        return view('pages.admin.pengaturan.data_waktu.index', compact('dataWaktu'));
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
            'durasi_pertandingan'=>'required'
        ]);

        $data= $request->all();
        DataWaktu::create($data);
        return redirect('/admin/data_waktu')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\DataWaktu  $dataWaktu
     * @return \Illuminate\Http\Response
     */
    public function show(DataWaktu $dataWaktu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\DataWaktu  $dataWaktu
     * @return \Illuminate\Http\Response
     */
    public function edit(DataWaktu $dataWaktu)
    {
        return view('pages.admin.pengaturan.data_waktu.edit', compact('dataWaktu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\DataWaktu  $dataWaktu
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DataWaktu $dataWaktu)
    {
        $request->validate([
            'durasi_pertandingan'=>'required'
        ]);

        $data= $request->all();
        DataWaktu::find($dataWaktu->id_durasi)->update($data);
        return redirect('/admin/data_waktu')->with('status', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\DataWaktu  $dataWaktu
     * @return \Illuminate\Http\Response
     */
    public function destroy(DataWaktu $dataWaktu)
    {
        DataWaktu::destroy($dataWaktu->id_durasi);
        return redirect('admin/data_waktu')->with('status', 'Data berhasil dihapus!');
    }
}

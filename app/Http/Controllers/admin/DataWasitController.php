<?php

namespace App\Http\Controllers\admin;

use App\DataWasit;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DataWasitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dataWasit = DataWasit::all();
        return view('pages.admin.pengaturan.data_wasit.index', compact('dataWasit'));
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
            'nama_wasit'=>'required'
        ]);

        $data= $request->all();
        DataWasit::create($data);
        return redirect('/admin/data_wasit')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\DataWasit  $dataWasit
     * @return \Illuminate\Http\Response
     */
    public function show(DataWasit $dataWasit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\DataWasit  $dataWasit
     * @return \Illuminate\Http\Response
     */
    public function edit(DataWasit $dataWasit)
    {
        return view('pages.admin.pengaturan.data_wasit.edit', compact('dataWasit'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\DataWasit  $dataWasit
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DataWasit $dataWasit)
    {
        $request->validate([
            'nama_wasit'=>'required'
        ]);

        $data= $request->all();
        DataWasit::find($dataWasit->id_wasit)->update($data);
        return redirect('/admin/data_wasit')->with('status', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\DataWasit  $dataWasit
     * @return \Illuminate\Http\Response
     */
    public function destroy(DataWasit $dataWasit)
    {
        DataWasit::destroy($dataWasit->id_wasit);
        return redirect('admin/data_wasit')->with('status', 'Data berhasil dihapus!');
    }
}

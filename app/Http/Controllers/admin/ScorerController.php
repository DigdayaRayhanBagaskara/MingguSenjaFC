<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\JadwalFunFootball;
use App\Scorer;
use App\TeamPosisi;
use App\User;
use Illuminate\Http\Request;

class ScorerController extends Controller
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
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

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
            'menit'=>'required',
            'username'=>'required',
        ]);
        $data = $request->all();
        $user = User::where('username', $data['username'])->first();
        $total_score = $user->score + 1;
        Scorer::create($data);
        return redirect('admin/team_posisi/'.$request->id_team_posisi);
    
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Scorer  $scorer
     * @return \Illuminate\Http\Response
     */
    public function show(Scorer $scorer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Scorer  $scorer
     * @return \Illuminate\Http\Response
     */
    public function edit(Scorer $scorer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Scorer  $scorer
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Scorer $scorer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Scorer  $scorer
     * @return \Illuminate\Http\Response
     */
    public function destroy(Scorer $scorer)
    {
        //
    }
}

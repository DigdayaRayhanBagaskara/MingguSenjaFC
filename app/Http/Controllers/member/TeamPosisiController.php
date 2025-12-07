<?php

namespace App\Http\Controllers\member;

use App\Http\Controllers\Controller;
use App\TeamPosisi;
use Illuminate\Http\Request;
use App\JadwalFunFootball;

class TeamPosisiController extends Controller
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
     * @param  \App\TeamPosisi  $teamPosisi
     * @return \Illuminate\Http\Response
     */
    public function show(TeamPosisi $teamPosisi, JadwalFunFootball $jadwalFunFootball)
    {
        
        return $teamPosisi;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\TeamPosisi  $teamPosisi
     * @return \Illuminate\Http\Response
     */
    public function edit(TeamPosisi $teamPosisi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\TeamPosisi  $teamPosisi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TeamPosisi $teamPosisi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\TeamPosisi  $teamPosisi
     * @return \Illuminate\Http\Response
     */
    public function destroy(TeamPosisi $teamPosisi)
    {
        //
    }
}

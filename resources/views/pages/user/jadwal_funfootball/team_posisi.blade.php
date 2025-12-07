@extends('templates.user')

@section('title','Posisi')

@section('content')

<!-- dashboard -->
<div class="row justify-content-center">
    <div class="col-sm-12">
        <div class="card shadow p-4 mb-2" style="border-radius:25px; margin-bottom:-500px">
            <div class="justify-content-center d-flex">
                <div class="row col-sm-10" style="padding:10px; margin-left:30px">
                    <div class="col-sm-6">
                        <table class="ml-4 col-sm-12" style="margin-right:700px;">
                            <tr>
                                <td>ID Pertandingan </td>
                                <td>:</td>
                                <td>
                                    MSFC{{str_pad($teamPosisi->jadwal->id_pertandingan, 2, 0, STR_PAD_LEFT)}}{{\Carbon\Carbon::create($teamPosisi->jadwal->tanggal)->format('dmY')}}
                                </td>
                            </tr>
                            <tr>
                                <td>Lapangan</td>
                                <td>:</td>
                                <td>{{$teamPosisi->jadwal->nama_lapangan}}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-sm-6">
                        <table class="col-sm-12">
                            <tr>
                                <td>Wasit </td>
                                <td></td>
                                <td>: {{$teamPosisi->jadwal->nama_wasit}}</td>
                            </tr>
                            <tr>
                                <td>Token </td>
                                <td></td>
                                <td>: {{$teamPosisi->jadwal->lapangan->jenis_token}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="justify-content-center d-flex">
                <div class="mt-3 shadow" style="width: 1040px;">
                    @if(
                    $teamPosisi->team1_p001 == Auth::user()->username or
                    $teamPosisi->team1_p002 == Auth::user()->username or
                    $teamPosisi->team1_p003 == Auth::user()->username or
                    $teamPosisi->team1_p004 == Auth::user()->username or
                    $teamPosisi->team1_p005 == Auth::user()->username or
                    $teamPosisi->team1_p006 == Auth::user()->username or
                    $teamPosisi->team1_p007 == Auth::user()->username or
                    $teamPosisi->team1_p008 == Auth::user()->username or
                    $teamPosisi->team1_p009 == Auth::user()->username or
                    $teamPosisi->team1_p010 == Auth::user()->username or
                    $teamPosisi->team1_p011 == Auth::user()->username or
                    $teamPosisi->team2_p001 == Auth::user()->username or
                    $teamPosisi->team2_p002 == Auth::user()->username or
                    $teamPosisi->team2_p003 == Auth::user()->username or
                    $teamPosisi->team2_p004 == Auth::user()->username or
                    $teamPosisi->team2_p005 == Auth::user()->username or
                    $teamPosisi->team2_p006 == Auth::user()->username or
                    $teamPosisi->team2_p007 == Auth::user()->username or
                    $teamPosisi->team2_p008 == Auth::user()->username or
                    $teamPosisi->team2_p009 == Auth::user()->username or
                    $teamPosisi->team2_p010 == Auth::user()->username or
                    $teamPosisi->team2_p011 == Auth::user()->username
                    )
                    <div class="">

                        <img src="../../backend/img/lapangan1.jpg" style="width: 1040px;  border-radius:30px" alt="">

                        <div class="">
                            @if($teamPosisi->team1_p001 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p1GK"
                                style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p001}}"
                                class="fas fa-user p1GK" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team1_p002 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p2BTkiri" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p002}}"
                                class="fas fa-user p2BTkiri" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team1_p003 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p3BTkanan" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p003}}"
                                class="fas fa-user p3BTkanan" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team1_p004 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p4BSkiri" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p004}}"
                                class="fas fa-user p4BSkiri" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team1_p005 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p5BSkanan" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p005}}"
                                class="fas fa-user p5BSkanan" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team1_p006 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p6GLtengah" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p006}}"
                                class="fas fa-user p6GLtengah" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team1_p007 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p7GLkiri" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p007}}"
                                class="fas fa-user p7GLkiri" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team1_p008 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p8GLkanan" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p008}}"
                                class="fas fa-user p8GLkanan" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team1_p009 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p9Ptengah" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p009}}"
                                class="fas fa-user p9Ptengah" style="text-decoration: none; color:black;"></i>
                            @endif
                            @if($teamPosisi->team1_p010 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p10Pkiri" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p010}}"
                                class="fas fa-user p10Pkiri" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team1_p011 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p11Pkanan" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p011}}"
                                class="fas fa-user p11Pkanan" style="text-decoration: none; color:black;"></i>
                            @endif
                        </div>
                        <div class="">
                            @if($teamPosisi->team2_p001 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p1GK2"
                                style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p001}}"
                                class="fas fa-user p1GK2" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team2_p002 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p2BTkiri2" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p002}}"
                                class="fas fa-user p2BTkiri2" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team2_p003 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p3BTkanan2" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p003}}"
                                class="fas fa-user p3BTkanan2" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team2_p004 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p4BSkiri2" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p004}}"
                                class="fas fa-user p4BSkiri2" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team2_p005 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p5BSkanan2" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p005}}"
                                class="fas fa-user p5BSkanan2" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team2_p006 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p6GLtengah2" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p006}}"
                                class="fas fa-user p6GLtengah2" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team2_p007 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p7GLkiri2" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p007}}"
                                class="fas fa-user p7GLkiri2" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team2_p008 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p8GLkanan2" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p008}}"
                                class="fas fa-user p8GLkanan2" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team2_p009 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p9Ptengah2" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p009}}"
                                class="fas fa-user p9Ptengah2" style="text-decoration: none; color:black;"></i>
                            @endif
                            @if($teamPosisi->team2_p010 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p10Pkiri2" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p010}}"
                                class="fas fa-user p10Pkiri2" style="text-decoration: none; color:black;"></i>
                            @endif

                            @if($teamPosisi->team2_p011 == null)

                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p11Pkanan2" style="text-decoration: none; color:black;"></i>
                            @else
                            <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p011}}"
                                class="fas fa-user p11Pkanan2" style="text-decoration: none; color:black;"></i>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="">
                        <img src="../../backend/img/lapangan1.jpg" style="width: 1040px; border-radius:30px" alt="">

                        <table border="1">
                            <tr>
                                <td colspan="11" class="align-middle text-center">{{$teamPosisi->jadwal->nama_team_1}}
                                </td>
                                <td rowspan="3" class="align-middle text-center">VS</td>
                                <td colspan="11" class="align-middle text-center">{{$teamPosisi->jadwal->nama_team_2}}
                                </td>
                            </tr>
                            <tr>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team1_p001 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team1_p001" value="team1_p001">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi GK di {{$teamPosisi->jadwal->nama_team_1}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? <br> Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p001}}"
                                        class="fas fa-user p1GKN" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team1_p002 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team1_p002" value="team1_p002">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi BTkiri di {{$teamPosisi->jadwal->nama_team_1}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p002}}"
                                        class="fas fa-user p2BTkiriN" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team1_p003 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team1_p003" value="team1_p003">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi BTkanan di {{$teamPosisi->jadwal->nama_team_1}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user p3BT"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p003}}"
                                        class="fas fa-user p3BTkananN" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team1_p004 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team1_p004" value="team1_p004">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi BSkiri di {{$teamPosisi->jadwal->nama_team_1}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p004}}"
                                        class="fas fa-user p4BSkiriN" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team1_p005 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team1_p005" value="team1_p005">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi BSkanan di {{$teamPosisi->jadwal->nama_team_1}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user p5BS"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p005}}"
                                        class="fas fa-user p5BSkananN" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team1_p006 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team1_p006" value="team1_p006">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi GLtengah di {{$teamPosisi->jadwal->nama_team_1}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user "></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p006}}"
                                        class="fas fa-user p6GLtengahN" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team1_p007 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team1_p007" value="team1_p007">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi GLkiri di {{$teamPosisi->jadwal->nama_team_1}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p007}}"
                                        class="fas fa-user p7GLkiriN" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team1_p008 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team1_p008" value="team1_p008">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi GLkanan di {{$teamPosisi->jadwal->nama_team_1}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user p8GL"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p008}}"
                                        class="fas fa-user p8GLkananN" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team1_p009 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team1_p009" value="team1_p009">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi Ptengah di {{$teamPosisi->jadwal->nama_team_1}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p009}}"
                                        class="fas fa-user p9PtengahN" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team1_p010 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team1_p010" value="team1_p010">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi 0Pkiri di {{$teamPosisi->jadwal->nama_team_1}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p010}}"
                                        class="fas fa-user p10PkiriN" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team1_p011 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team1_p011" value="team1_p011">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi P Kiri di {{$teamPosisi->jadwal->nama_team_1}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user p11P"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p011}}"
                                        class="fas fa-user p11PkananN" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team2_p001 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team2_p001" value="team2_p001">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi GK di {{$teamPosisi->jadwal->nama_team_2}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p001}}"
                                        class="fas fa-user p1GK2N" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team2_p002 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team2_p002" value="team2_p002">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi BTkiri di {{$teamPosisi->jadwal->nama_team_2}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user "></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p002}}"
                                        class="fas fa-user p2BTkiri2N" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team2_p003 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team2_p003" value="team2_p003">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi BTkanan di {{$teamPosisi->jadwal->nama_team_2}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user "></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p003}}"
                                        class="fas fa-user p3BTkanan2N" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team2_p004 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team2_p004" value="team2_p004">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi BSkiri di {{$teamPosisi->jadwal->nama_team_2}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user "></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p004}}"
                                        class="fas fa-user p4BSkiri2N" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team2_p005 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team2_p005" value="team2_p005">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi BSkanan di {{$teamPosisi->jadwal->nama_team_2}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user "></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p005}}"
                                        class="fas fa-user p5BSkanan2N" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team2_p006 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team2_p006" value="team2_p006">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi GLtengah di {{$teamPosisi->jadwal->nama_team_2}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user p"></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p006}}"
                                        class="fas fa-user p6GLtengah2N"
                                        style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team2_p007 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team2_p007" value="team2_p007">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi GLkiri di {{$teamPosisi->jadwal->nama_team_2}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user "></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p007}}"
                                        class="fas fa-user p7GLkiri2N" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team2_p008 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team2_p008" value="team2_p008">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi GLkanan di {{$teamPosisi->jadwal->nama_team_2}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user "></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p008}}"
                                        class="fas fa-user p8GLkanan2N" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team2_p009 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team2_p009" value="team2_p009">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi Ptengah di {{$teamPosisi->jadwal->nama_team_2}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user "></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p009}}"
                                        class="fas fa-user p9Ptengah2N" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team2_p010 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team2_p010" value="team2_p010">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi P Kiri di {{$teamPosisi->jadwal->nama_team_2}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user "></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p010}}"
                                        class="fas fa-user p10Pkiri2N" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    @if($teamPosisi->team2_p011 == null)
                                    <form action="/member/team_posisi/update/{{$teamPosisi->id_team_posisi}}"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                        <input type="hidden" name="gold" value="{{Auth::user()->gold}}">
                                        <input type="hidden" name="silver" value="{{Auth::user()->silver}}">
                                        <input type="hidden" name="jenis_token"
                                            value="{{$teamPosisi->jadwal->lapangan->jenis_token}}">
                                        <input type="hidden" name="team2_p011" value="team2_p011">
                                        <button
                                            style="text-decoration:none; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;"
                                            onclick="return confirm('Apakah anda yakin ingin memilih posisi P Kiri di {{$teamPosisi->jadwal->nama_team_2}} dengan menukarkan 1 Token {{$teamPosisi->jadwal->lapangan->jenis_token}} pada pertandingan Pukul {{$waktu}} Tanggal {{$tanggal}}? Poisis yang telah anda pilih tidak dapat diubah lagi! Anda yakin?')"
                                            type="submit"><i class="far fa-user "></i></button>
                                    </form>
                                    @else
                                    <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team2_p011}}"
                                        class="fas fa-user p11Pkanan2N" style="text-decoration: none; color:black;"></i>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="align-middle text-center">GK</td>
                                <td class="align-middle text-center">BT Kiri</td>
                                <td class="align-middle text-center">BT Kanan</td>
                                <td class="align-middle text-center">BS Kiri</td>
                                <td class="align-middle text-center">BS Kanan</td>
                                <td class="align-middle text-center">GL Tengah</td>
                                <td class="align-middle text-center">GL Kiri</td>
                                <td class="align-middle text-center">GL Kanan</td>
                                <td class="align-middle text-center">P Tengah</td>
                                <td class="align-middle text-center">P Kiri</td>
                                <td class="align-middle text-center">P Kanan</td>
                                <td class="align-middle text-center">GK</td>
                                <td class="align-middle text-center">BT Kiri</td>
                                <td class="align-middle text-center">BT Kanan</td>
                                <td class="align-middle text-center">BS Kiri</td>
                                <td class="align-middle text-center">BS Kanan</td>
                                <td class="align-middle text-center">GL Tengah</td>
                                <td class="align-middle text-center">GL Kiri</td>
                                <td class="align-middle text-center">GL Kanan</td>
                                <td class="align-middle text-center">P Tengah</td>
                                <td class="align-middle text-center">P Kiri</td>
                                <td class="align-middle text-center">P Kanan</td>
                            </tr>
                        </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- dashboard -->

    @endsection

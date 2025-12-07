@extends('layouts.app')

@section('content')
@if($jumlah == null)
<div class="container" style="background-image: ('../../backend/img/lapangan.png')">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow p-4 mb-2" style="border-radius:25px;">
                <div class="justify-content-center d-flex">
                    <div class="row mb-2">
                        <table style="margin-right:400px;">
                            <tr>
                                <td style="font-size: 20px; color:black;">Jadwal Pertandingan</td>
                                <td>:</td>
                                <td>
                                    <form action="">
                                        @csrf
                                        <select name="keyword" class="form-control" id="">
                                            <option value=""></option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="justify-content-center d-flex row">
                    <table class="" style="margin-right:240px;">
                        <tr>
                            <td>Wasit</td>
                            <td>:</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Lapangan</td>
                            <td>:</td>
                            <td></td>
                        </tr>
                    </table>
                    <table class="" style="margin-right:200px;">
                        <tr>
                            <td>Status Pertandingan</td>
                            <td>:</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Babak</td>
                            <td>:</td>
                            <td></td>
                        </tr>
                    </table>
                </div>
                <div class="justify-content-center d-flex">
                    <div class="">

                        <img src="../../backend/img/lapangan1.jpg" class="ml-2"
                            style="width: 680px;  border-radius:15px;" alt="">

                        <div class="" style="margin-top: 100px;">
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p1GK"
                                style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p2BTkiri" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p3BTkanan" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p4BSkiri" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p5BSkanan" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p6GLtengah" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p7GLkiri" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p8GLkanan" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p9Ptengah" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p10Pkiri" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p11Pkanan" style="text-decoration: none; color:black;"></i>
                        </div>
                        <div class="">
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p1GK2"
                                style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p2BTkiri2" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p3BTkanan2" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p4BSkiri2" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p5BSkanan2" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p6GLtengah2" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p7GLkiri2" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p8GLkanan2" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p9Ptengah2" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p10Pkiri2" style="text-decoration: none; color:black;"></i>
                            <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                class="far fa-user p11Pkanan2" style="text-decoration: none; color:black;"></i>
                        </div>
                        <div class="row text-center">
                            <div class="textgol "><b> Scorer : </b>
                            </div>
                            <div class="textscore ml-3"><br><br> <b>Score : <br>
                                    VS
                                    <br>
                                    :
                                </b>
                            </div>
                            <div class="textgol1 ml-3 text-center"><b> Scorer :</b>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card" style="border-radius:25px;">
                <div class="card-header text-center">{{ __('Login') }}</div>

                <div class="card-body">
                    @if(session("status"))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{session('status')}}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    @endif
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="username"
                                class="col-md-4 col-form-label text-md-right">{{ __('Username') }}</label>

                            <div class="col-md-6">
                                <input id="username" type="text"
                                    class="form-control @error('username') is-invalid @enderror" name="username"
                                    value="{{ old('username') }}" required autocomplete="username" autofocus>

                                @error('username')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password"
                                class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    required autocomplete="current-password">

                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-2">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>
                            </div>
                        </div>
                        <hr>

                        <div class="form-group" style="margin-left: 30px;">
                            <div class="col-md-12">
                                Belum Memiliki Akun?
                                <a class="btn btn-link" href="{{ route('register') }}">
                                    {{ __('Daftar!') }}
                                </a>
                            </div>
                            <div class="col-md-12">
                                Lupa Password?
                                <a class="btn btn-link" href="/contact_person">
                                    {{ __('Hubungi Admin!') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card shadow p-4 mt-3" style="border-radius:25px;">
                <div class="card-body">
                    <h5 class="card-title text-center"><b>TOP SCORER</b></h5>
                </div>

            </div>
        </div>
    </div>
    @else
    <div class="container" style="background-image: ('../../backend/img/lapangan.png')">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow p-4 mb-2" style="border-radius:25px;" id="login">
                    <div class="justify-content-center d-flex">
                        <div class="row mb-2">
                            <table style="margin-right:190px;">
                                <tr>
                                    <td style="font-size: 20px; color:black;">Jadwal Pertandingan</td>
                                    <td>:</td>
                                    <td>
                                        <select name="keyword" class="form-control" id="id_pertandingan">
                                            @foreach($jadwal as $row)
                                            <option value="{{$row->id_pertandingan}}"><button type="submit"
                                                    class="btn btn-success">{{\Carbon\Carbon::create($row->tanggal)->format('D')}},
                                                    {{\Carbon\Carbon::create($row->tanggal)->format('d F Y')}} | Pukul
                                                    {{$row->waktu}}</button></option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="justify-content-center d-flex row">
                        <table class="" style="margin-right:100px;">
                            <tr>
                                <td>Wasit</td>
                                <td>:</td>
                                <td>{{$jadwalFunFootball->nama_wasit}}</td>
                            </tr>
                            <tr>
                                <td>Lapangan</td>
                                <td>:</td>
                                <td>{{$jadwalFunFootball->nama_lapangan}}</td>
                            </tr>
                        </table>
                        <table class="" style="margin-right:50px;">
                            <tr>
                                <td>Status Pertandingan</td>
                                <td>:</td>
                                <td>{{$jadwalFunFootball->status_babak1}} berlangsung</td>
                            </tr>
                            <tr>
                                <td>Babak</td>
                                <td>:</td>
                                <td>
                                    @if($jadwalFunFootball->status_babak2 == 'sedang')
                                    Babak II {{$jadwalFunFootball->nama_team_1}} VS {{$jadwalFunFootball->nama_team_2}}
                                    @else
                                    Babak I {{$jadwalFunFootball->nama_team_1}} VS {{$jadwalFunFootball->nama_team_2}}
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="justify-content-center d-flex">
                        <div class="">

                            <img src="../../backend/img/lapangan1.jpg" class="ml-2"
                                style="width: 680px; border-radius:15px;" alt="">

                            <div class="" style="margin-top: 100px;">
                                @if($jadwalFunFootball->posisi->team1_p001 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p1GK" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team1_p001}}" class="fas fa-user p1GK"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team1_p002 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p2BTkiri" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team1_p002}}" class="fas fa-user p2BTkiri"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team1_p003 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p3BTkanan" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team1_p003}}" class="fas fa-user p3BTkanan"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team1_p004 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p4BSkiri" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team1_p004}}" class="fas fa-user p4BSkiri"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team1_p005 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p5BSkanan" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team1_p005}}" class="fas fa-user p5BSkanan"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team1_p006 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p6GLtengah" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team1_p006}}" class="fas fa-user p6GLtengah"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team1_p007 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p7GLkiri" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team1_p007}}" class="fas fa-user p7GLkiri"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team1_p008 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p8GLkanan" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team1_p008}}" class="fas fa-user p8GLkanan"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team1_p009 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p9Ptengah" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team1_p009}}" class="fas fa-user p9Ptengah"
                                    style="text-decoration: none; color:black;"></i>
                                @endif
                                @if($jadwalFunFootball->posisi->team1_p010 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p10Pkiri" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team1_p010}}" class="fas fa-user p10Pkiri"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team1_p011 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p11Pkanan" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team1_p011}}" class="fas fa-user p11Pkanan"
                                    style="text-decoration: none; color:black;"></i>
                                @endif
                            </div>
                            <div class="">
                                @if($jadwalFunFootball->posisi->team2_p001 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p1GK2" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team2_p001}}" class="fas fa-user p1GK2"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team2_p002 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p2BTkiri2" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team2_p002}}" class="fas fa-user p2BTkiri2"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team2_p003 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p3BTkanan2" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team2_p003}}" class="fas fa-user p3BTkanan2"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team2_p004 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p4BSkiri2" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team2_p004}}" class="fas fa-user p4BSkiri2"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team2_p005 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p5BSkanan2" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team2_p005}}" class="fas fa-user p5BSkanan2"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team2_p006 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p6GLtengah2" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team2_p006}}" class="fas fa-user p6GLtengah2"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team2_p007 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p7GLkiri2" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team2_p007}}" class="fas fa-user p7GLkiri2"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team2_p008 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p8GLkanan2" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team2_p008}}" class="fas fa-user p8GLkanan2"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team2_p009 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p9Ptengah2" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team2_p009}}" class="fas fa-user p9Ptengah2"
                                    style="text-decoration: none; color:black;"></i>
                                @endif
                                @if($jadwalFunFootball->posisi->team2_p010 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p10Pkiri2" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team2_p010}}" class="fas fa-user p10Pkiri2"
                                    style="text-decoration: none; color:black;"></i>
                                @endif

                                @if($jadwalFunFootball->posisi->team2_p011 == null)

                                <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                                    class="far fa-user p11Pkanan2" style="text-decoration: none; color:black;"></i>
                                @else
                                <i data-toggle="tooltip" data-placement="top"
                                    title="{{$jadwalFunFootball->posisi->team2_p011}}" class="fas fa-user p11Pkanan2"
                                    style="text-decoration: none; color:black;"></i>
                                @endif
                            </div>
                            <div class="row text-center">
                                <div class="textgol "><b> Scorer {{$jadwalFunFootball->nama_team_1}} : </b>
                                    <br>
                                    @foreach($scorer1 as $row)
                                    {{$row->username}}'{{$row->menit}} <br>
                                    @endforeach
                                </div>
                                <div class="textscore ml-3"><br><br> <b>Score : <br>
                                        {{$jadwalFunFootball->nama_team_1}} VS
                                        {{$jadwalFunFootball->nama_team_2}} <br>
                                        {{$total_score1}} : {{$total_score2}}
                                    </b>
                                </div>
                                <div class="textgol1 ml-3 text-center"><b> Scorer {{$jadwalFunFootball->nama_team_2}}
                                        :</b>
                                    <br>
                                    @foreach($scorer2 as $row)
                                    {{$row->username}}'{{$row->menit}} <br>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card" style="border-radius:25px;">
                    <div class="card-header text-center">{{ __('Login') }}</div>

                    <div class="card-body">
                        @if(session("status"))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{session('status')}}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="form-group row">
                                <label for="username"
                                    class="col-md-4 col-form-label text-md-right">{{ __('Username') }}</label>

                                <div class="col-md-6">
                                    <input id="username" type="text"
                                        class="form-control @error('username') is-invalid @enderror" name="username"
                                        value="{{ old('username') }}" required autocomplete="username" autofocus>

                                    @error('username')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="password"
                                    class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                                <div class="col-md-6">
                                    <input id="password" type="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        required autocomplete="current-password">

                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-2">
                                <div class="col-md-8 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('Login') }}
                                    </button>
                                </div>
                            </div>
                            <hr>

                            <div class="form-group" style="margin-left: 30px;">
                                <div class="col-md-12">
                                    Belum Memiliki Akun?
                                    <a class="btn btn-link" href="{{ route('register') }}">
                                        {{ __('Daftar!') }}
                                    </a>
                                </div>
                                <div class="col-md-12">
                                    Lupa Password?
                                    <a class="btn btn-link" href="/contact_person">
                                        {{ __('Hubungi Admin!') }}
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card shadow p-4 mt-3" style="border-radius:25px;">
                    <div class="card-body">
                        <h5 class="card-title text-center"><b>TOP SCORER</b></h5>
                        <center>
                            <hr>
                            <img class="rounded-circle" width="280px" src="{{Storage::url($topscorer->foto)}}" alt="">
                            <hr>
                            {{$topscorer->username}} : {{$total_topscorer}}
                        </center>
                    </div>

                </div>
            </div>
        </div>
        @endif
        @endsection

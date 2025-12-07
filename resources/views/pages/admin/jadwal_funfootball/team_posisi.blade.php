@extends('templates.admin')

@section('title','Partisipasi Member')

@section('content')

<!-- dashboard -->
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow p-4 mb-2" style="border-radius:25px;">
            <div class="justify-content-center d-flex">
                <div class="row">
                    <div class="col-sm-6 ">
                        <table class="ml-4 col-sm-12" style="margin-right:40px">
                            <tr>
                                <td>ID Pertandingan</td>
                                <td>:
                                    MSFC{{$teamPosisi->jadwal->id_pertandingan}}{{\Carbon\Carbon::create($teamPosisi->jadwal->tanggal)->format('dmY')}}
                                </td>
                            </tr>
                            <tr>
                                <td>Lapangan</td>
                                <td>: {{$teamPosisi->jadwal->nama_lapangan}}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-sm-6">
                        <table class="col-sm-12" style="margin-left:40px">
                            <tr>
                                <td>Wasit</td>
                                <td>: {{$teamPosisi->jadwal->nama_wasit}}</td>
                            </tr>
                            <tr>
                                <td>Babak</td>
                                <td>
                                    : @if($teamPosisi->jadwal->status_babak2 == 'sedang')
                                    Babak II {{$teamPosisi->jadwal->nama_team_1}} VS
                                    {{$teamPosisi->jadwal->nama_team_2}}
                                    @else
                                    Babak I {{$teamPosisi->jadwal->nama_team_1}} VS {{$teamPosisi->jadwal->nama_team_2}}
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <br>
            <div class="justify-content-center d-flex">
                <div class="">

                    <img src="../../backend/img/lapangan1.jpg" style="width: 680px;" alt="">
                    <div class="" style="margin-top: 100px;">
                        @if($teamPosisi->team1_p001 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p1GK"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p001}}"
                            class="fas fa-user p1GK" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($teamPosisi->team1_p002 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p2BTkiri"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p002}}"
                            class="fas fa-user p2BTkiri" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($teamPosisi->team1_p003 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p3BTkanan"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p003}}"
                            class="fas fa-user p3BTkanan" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($teamPosisi->team1_p004 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p4BSkiri"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p004}}"
                            class="fas fa-user p4BSkiri" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($teamPosisi->team1_p005 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p5BSkanan"
                            style="text-decoration: none; color:black;"></i>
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

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p7GLkiri"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p007}}"
                            class="fas fa-user p7GLkiri" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($teamPosisi->team1_p008 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p8GLkanan"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p008}}"
                            class="fas fa-user p8GLkanan" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($teamPosisi->team1_p009 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p9Ptengah"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p009}}"
                            class="fas fa-user p9Ptengah" style="text-decoration: none; color:black;"></i>
                        @endif
                        @if($teamPosisi->team1_p010 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p10Pkiri"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$teamPosisi->team1_p010}}"
                            class="fas fa-user p10Pkiri" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($teamPosisi->team1_p011 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p11Pkanan"
                            style="text-decoration: none; color:black;"></i>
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

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p2BTkiri2"
                            style="text-decoration: none; color:black;"></i>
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

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p4BSkiri2"
                            style="text-decoration: none; color:black;"></i>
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

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p7GLkiri2"
                            style="text-decoration: none; color:black;"></i>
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

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p10Pkiri2"
                            style="text-decoration: none; color:black;"></i>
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
            </div>
        </div>
        <div class="card shadow p-4 mb-2" style="border-radius:25px;">
            <div class="justify-content-center d-flex">
                <div class="row col-sm-12">
                    <table class="table table-bordered text-center" border="5">
                        <tr>
                            <td colspan="2 ">
                                <p>Score <br>
                                    <span style="color:black; font-size:24px">{{$teamPosisi->jadwal->nama_team_1}} VS
                                        {{$teamPosisi->jadwal->nama_team_2}} <br>
                                        {{$total_score1}} : {{$total_score2}}</span>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <p style="color:black; font-size:24px">Scorer:</p>
                                    @foreach($scorer1 as $row)
                                        {{$row->username}}'{{$row->menit}} <br>
                                    @endforeach
                            </td>
                            <td>
                                <p style="color:black; font-size:24px">Scorer:</p>
                                @foreach($scorer2 as $row)
                                        {{$row->username}}'{{$row->menit}}
                                    @endforeach
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card shadow">
            <div class="card-header text-center">Tambah Scorer {{$teamPosisi->jadwal->nama_team_1}}</div>
            <div class="card-body">
                <div class="table-responsive">
                    <form action="/admin/scorer" method="post">
                        @csrf
                        <table class="table">
                            <tr>
                                <td class="align-middle">Username</td>
                                <td class="align-middle">:</td>
                                <td class="align-middle">
                                    <select name="username" class="form-control" id="">
                                        <option value="{{$teamPosisi->team1_p001}}">{{$teamPosisi->team1_p001}}
                                        </option>
                                        <option value="{{$teamPosisi->team1_p002}}">{{$teamPosisi->team1_p002}}
                                        </option>
                                        <option value="{{$teamPosisi->team1_p003}}">{{$teamPosisi->team1_p003}}
                                        </option>
                                        <option value="{{$teamPosisi->team1_p004}}">{{$teamPosisi->team1_p004}}
                                        </option>
                                        <option value="{{$teamPosisi->team1_p005}}">{{$teamPosisi->team1_p005}}
                                        </option>
                                        <option value="{{$teamPosisi->team1_p006}}">{{$teamPosisi->team1_p006}}
                                        </option>
                                        <option value="{{$teamPosisi->team1_p007}}">{{$teamPosisi->team1_p007}}
                                        </option>
                                        <option value="{{$teamPosisi->team1_p008}}">{{$teamPosisi->team1_p008}}
                                        </option>
                                        <option value="{{$teamPosisi->team1_p009}}">{{$teamPosisi->team1_p009}}
                                        </option>
                                        <option value="{{$teamPosisi->team1_p010}}">{{$teamPosisi->team1_p010}}
                                        </option>
                                        <option value="{{$teamPosisi->team1_p011}}">{{$teamPosisi->team1_p011}}
                                        </option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td class="align-middle">Menit</td>
                                <td class="align-middle">:</td>
                                <td class="align-middle">
                                    <input type="hidden" name="nama_team"
                                        value="{{$teamPosisi->jadwal->nama_team_1}}">
                                    <input type="hidden" name="id_pertandingan" value="{{$teamPosisi->jadwal->id_pertandingan}}"
                                        id="">
                                    <input type="hidden" name="id_team_posisi" value="{{$teamPosisi->id_team_posisi}}"
                                        id="">
                                    <input type="text" name="menit"
                                        class="form-control @error ('menit') is-invalid @enderror"
                                        placeholder="Enter Menit" required autocomplete="menit" autofocus>
                                    <div class="invalid-feedback">
                                        Tolong masukkan Menit nya!
                                    </div>
                                </td>
                            </tr>
                        </table>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-footer">
                <div class="table-responsive">
                    <form action="">
                        <table class="table">
                            @foreach($scorer1 as $row)
                            <tr>
                                <td class="align-middle">{{$loop->iteration}}</td>
                                <td class="align-middle">{{$row->username}}</td>
                                <td class="align-middle">{{$row->menit}}</td>
                                <td></td>
                            </tr>
                            @endforeach
                        </table>
                    </form>
                </div>
            </div>
        </div>
        <div class="card shadow mt-2">
            <div class="card-header text-center">Tambah Scorer {{$teamPosisi->jadwal->nama_team_1}}</div>
            <div class="card-body">
                <div class="table-responsive">
                    <form action="/admin/scorer" method="post">
                        @csrf
                        <table class="table">
                            <tr>
                                <td class="align-middle">Username</td>
                                <td class="align-middle">:</td>
                                <td class="align-middle">
                                    <select name="username" class="form-control" id="">
                                        <option value="{{$teamPosisi->team2_p001}}">{{$teamPosisi->team2_p001}}
                                        </option>
                                        <option value="{{$teamPosisi->team2_p002}}">{{$teamPosisi->team2_p002}}
                                        </option>
                                        <option value="{{$teamPosisi->team2_p003}}">{{$teamPosisi->team2_p003}}
                                        </option>
                                        <option value="{{$teamPosisi->team2_p004}}">{{$teamPosisi->team2_p004}}
                                        </option>
                                        <option value="{{$teamPosisi->team2_p005}}">{{$teamPosisi->team2_p005}}
                                        </option>
                                        <option value="{{$teamPosisi->team2_p006}}">{{$teamPosisi->team2_p006}}
                                        </option>
                                        <option value="{{$teamPosisi->team2_p007}}">{{$teamPosisi->team2_p007}}
                                        </option>
                                        <option value="{{$teamPosisi->team2_p008}}">{{$teamPosisi->team2_p008}}
                                        </option>
                                        <option value="{{$teamPosisi->team2_p009}}">{{$teamPosisi->team2_p009}}
                                        </option>
                                        <option value="{{$teamPosisi->team2_p010}}">{{$teamPosisi->team2_p010}}
                                        </option>
                                        <option value="{{$teamPosisi->team2_p011}}">{{$teamPosisi->team2_p011}}
                                        </option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td class="align-middle">Menit</td>
                                <td class="align-middle">:</td>
                                <td class="align-middle">
                                    <input type="hidden" name="nama_team"
                                        value="{{$teamPosisi->jadwal->nama_team_2}}">
                                    <input type="hidden" name="id_pertandingan" value="{{$teamPosisi->jadwal->id_pertandingan}}"
                                        id="">
                                    <input type="hidden" name="id_team_posisi" value="{{$teamPosisi->id_team_posisi}}"
                                        id="">
                                    <input type="text" name="menit"
                                        class="form-control @error ('menit') is-invalid @enderror"
                                        placeholder="Enter Menit" required autocomplete="menit" autofocus>
                                    <div class="invalid-feedback">
                                        Tolong masukkan Menit nya!
                                    </div>
                                </td>
                            </tr>
                        </table>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-footer">
                <div class="table-responsive">
                    <form action="">
                        <table class="table">
                            @foreach($scorer2 as $row)
                            <tr>
                                <td class="align-middle">{{$loop->iteration}}</td>
                                <td class="align-middle">{{$row->username}}</td>
                                <td class="align-middle">{{$row->menit}}</td>
                                <td></td>
                            </tr>
                            @endforeach
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- dashboard -->

@endsection

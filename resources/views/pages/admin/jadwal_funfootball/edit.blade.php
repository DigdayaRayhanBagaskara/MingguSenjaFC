@extends('templates.admin')

@section('title','Jadwal Fun Foot')

@section('content')

<!-- dashboard -->
<div class="row">
    <div class="col-sm-8 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 text-center" style="color: white; font-size:22px;">Jadwal Fun Football - Edit</div>
        </div>
        <div class="card shadow p-4 mb-2">
        @if(session("status"))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{session('status')}}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif
            @if(session("danger"))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{session('danger')}}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif  
            <form action="/admin/edit_datamember/update/{{$jadwalFunFootball->id_pertandingan}}" method="POST" enctype="multipart/form-data">
                @method('patch')
                @csrf
                <div class="row">
                    <div class="col-sm-8">
                        <div class="card-body">
                            <hr>
                            
                    <table class="table">
                        <tr>
                            <td>Tanggal</td>
                            <td>:</td>
                            <td>
                                <input type="date" name="tanggal"
                                    class="form-control @error ('tanggal') is-invalid @enderror"
                                    placeholder="Enter Tanggal" value="{{$jadwalFunFootball->tanggal}}" required autocomplete="tanggal" autofocus>{{$jadwalFunFootball->tanggal}}
                                <div class="invalid-feedback">
                                    Tolong masukkan Tanggal nya!
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Waktu</td>
                            <td>:</td>
                            <td>
                                <input type="time" name="waktu"
                                    class="form-control @error ('waktu') is-invalid @enderror" value="{{$jadwalFunFootball->waktu}}" placeholder="Enter Waktu" required
                                    autocomplete="waktu" autofocus>
                                <div class="invalid-feedback">
                                    Tolong masukkan Waktu nya!
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Lapangan</td>
                            <td>:</td>
                            <td>
                                <select name="nama_lapangan" required autofocus class="form-control" id="">
                                    <option value="{{$jadwalFunFootball->nama_lapangan}}">{{$jadwalFunFootball->nama_lapangan}}</option>
                                    @foreach($dataLapangan as $row)
                                    <option value="{{$row->nama_lapangan}}">{{$row->nama_lapangan}}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    Tolong masukkan Lapangan nya!
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Team I</td>
                            <td>:</td>
                            <td>
                                <select name="nama_team_1" required autofocus class="form-control" id="">
                                <option value="{{$jadwalFunFootball->nama_team_1}}">{{$jadwalFunFootball->nama_team_1}}</option>
                                    @foreach($dataTeam as $row)
                                    <option value="{{$row->nama_team}}">{{$row->nama_team}}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    Tolong masukkan Team I nya!
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Team II</td>
                            <td>:</td>
                            <td>
                                <select name="nama_team_2" required autofocus class="form-control" id="">
                                <option value="{{$jadwalFunFootball->nama_team_2}}">{{$jadwalFunFootball->nama_team_2}}</option>
                                    @foreach($dataTeam as $row)
                                    <option value="{{$row->nama_team}}">{{$row->nama_team}}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    Tolong masukkan Team II nya!
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Durasi</td>
                            <td>:</td>
                            <td>
                                <select name="durasi_pertandingan" required autofocus class="form-control" id="">
                                <option value="{{$jadwalFunFootball->durasi_pertandingan}}">{{$jadwalFunFootball->durasi_pertandingan}}</option>
                                    @foreach($dataWaktu as $row)
                                    <option value="{{$row->durasi_pertandingan}}">{{$row->durasi_pertandingan}} Menit
                                    </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    Tolong masukkan Durasi nya!
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Wasit</td>
                            <td>:</td>
                            <td>
                                <select name="nama_wasit" required autofocus class="form-control" id="">
                                <option value="{{$jadwalFunFootball->nama_wasit}}">{{$jadwalFunFootball->nama_wasit}}</option>
                                    @foreach($dataWasit as $row)
                                    <option value="{{$row->nama_wasit}}">{{$row->nama_wasit}}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    Tolong masukkan Wasit nya!
                                </div>
                            </td>
                        </tr>
                    </table>
                        </div>
                    </div>
                </div>
                <div class="card-body text-center">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="/admin/jadwal_funfootball" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- dashboard -->

@endsection

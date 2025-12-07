@extends('templates.admin')

@section('title','Fun Football')

@section('content')

<!-- dashboard -->
<div class="row">
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Jadwal Fun Football</div>
        </div>
        <div class="card shadow p-4">
            <div class="d-inline">
                Time : <p id="clock" class="d-inline"></p>
                <button type="button" class="btn btn-primary float-right" data-toggle="modal"
                    data-target="#exampleModal">
                    + Tambah Jadwal
                </button>
                <a href="/admin/cetak_jadwalfunfootball" target="blank"
                    class="card-link btn btn-info float-right mr-1">Cetak</a>
                <table>
                    <tr>
                        <td>Sort</td>
                        <td>:</td>
                        <td><input type="date" name="keyword_date" id="keyword_date" class="form-control"></td>
                        <td>
                            <select name="keyword" class="form-control" id="keyword">
                                <option value="belum">Belum Berlangsung</option>
                                <option value="sedang">Sedang Berlangsung</option>
                                <option value="sudah">Sudah Berlangsung</option>
                            </select>
                        </td>
                    </tr>
                </table>
                <!-- Button trigger modal -->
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

            </div>

            <hr>
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle  text-center" rowspan="2">No</th>
                            <th class="align-middle text-center" rowspan="2">ID Pertandingan</th>
                            <th class="align-middle text-center" rowspan="2">Tanggal</th>
                            <th class="align-middle text-center" rowspan="2">Waktu</th>
                            <th class="align-middle text-center" rowspan="2">Lapangan</th>
                            <th class="align-middle text-center" rowspan="2">Team I</th>
                            <th class="align-middle text-center" rowspan="2">Team II</th>
                            <th class="align-middle text-center" rowspan="2">Durasi</th>
                            <th class="align-middle text-center" rowspan="2">Wasit</th>
                            <th class="align-middle  text-center" colspan="3">Babak I</th>
                            <th class="align-middle  text-center" colspan="3">Babak II</th>
                            <th class="align-middle  text-center" rowspan="2">Status Pertandingan</th>
                            <th class="align-middle text-center" rowspan="2">Action</th>
                        </tr>
                        <tr>
                            <th class="align-middle text-center">Waktu</th>
                            <th class="align-middle text-center">Status</th>
                            <th class="align-middle text-center">Kickoff</th>
                            <th class="align-middle text-center">Waktu</th>
                            <th class="align-middle text-center">Status</th>
                            <th class="align-middle text-center">Kickoff</th>
                        </tr>
                    </thead>
                    <tbody id="datajadwal">
                        @foreach($jadwalFunFootball as $row)
                        <tr>
                            <td class="align-middle text-center">{{$loop->iteration}}</td>
                            <td class="align-middle text-center">
                                @if($row->status_pertandingan == 'belum')
                                MSFC{{str_pad($row->id_pertandingan, 2, 0, STR_PAD_LEFT)}}{{\Carbon\Carbon::create($row->tanggal)->format('dmY')}}
                                @else
                                <a href="/admin/team_posisi/{{$row->id_team_posisi}}"
                                    style="text-decoration: none;color:black;">MSFC{{str_pad($row->id_pertandingan, 2, 0, STR_PAD_LEFT)}}{{\Carbon\Carbon::create($row->tanggal)->format('dmY')}}</a>
                                @endif
                            </td>
                            <td class="align-middle v">{{\Carbon\Carbon::create($row->tanggal)->format('d/m/Y')}}</td>
                            <td class="align-middle text-center">{{$row->waktu}}</td>
                            <td class="align-middle text-center">{{$row->nama_lapangan}}</td>
                            <td class="align-middle text-center">{{$row->nama_team_1}}</td>
                            <td class="align-middle text-center">{{$row->nama_team_2}}</td>
                            <td class="align-middle text-center">{{$row->durasi_pertandingan}}menit</td>
                            <td class="align-middle text-center">{{$row->nama_wasit}}</td>
                            <td class="align-middle text-center">{{$row->waktu_babak1}}</td>
                            <td class="align-middle text-center">{{$row->status_babak1}}</td>
                            <td class="align-middle text-center">
                                @if($row->status_babak1 == 'belum')
                                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                                    @method('patch')
                                    @csrf
                                    <input type="hidden" name="kick_off1" value="{{$row->status_babak1}}">
                                    <input type="hidden" name="start" value="start">
                                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                                    <button class="btn btn-primary mr-1">Start</button>
                                </form>
                                @elseif($row->status_babak1 == 'sedang')
                                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                                    @method('patch')
                                    @csrf
                                    <input type="hidden" name="kick_off1" value="{{$row->status_babak1}}">
                                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                                    <input type="hidden" name="cancel" value="cancel">
                                    <button class="btn btn-warning">Cancel</button>
                                </form>
                                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                                    @method('patch')
                                    @csrf
                                    <input type="hidden" name="kick_off1" value="{{$row->status_babak1}}">
                                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                                    <input type="hidden" name="end" value="end">
                                    <button class="btn btn-danger">Akhiri</button>
                                </form>
                                @elseif('sudah')
                                <div class="bg-success text-light">Selesai</div>
                                @endif
                            </td>
                            <td class="align-middle text-center">{{$row->waktu_babak2}}</td>
                            <td class="align-middle text-center">{{$row->status_babak2}}</td>
                            <td class="align-middle text-center">
                                @if($row->status_babak2 == 'belum')
                                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                                    @method('patch')
                                    @csrf
                                    <input type="hidden" name="kick_off2" value="{{$row->status_babak2}}">
                                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                                    <input type="hidden" name="status_babak1" value="{{$row->status_babak1}}">
                                    <input type="hidden" name="start" value="start">
                                    <button class="btn btn-primary mr-1">Start</button>
                                </form>
                                @elseif($row->status_babak2 == 'sedang')
                                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                                    @method('patch')
                                    @csrf
                                    <input type="hidden" name="kick_off2" value="{{$row->status_babak2}}">
                                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                                    <input type="hidden" name="status_babak1" value="{{$row->status_babak1}}">
                                    <input type="hidden" name="cancel" value="cancel">
                                    <button class="btn btn-warning">Cancel</button>
                                </form>
                                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                                    @method('patch')
                                    @csrf
                                    <input type="hidden" name="kick_off2" value="{{$row->status_babak2}}">
                                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                                    <input type="hidden" name="status_babak1" value="{{$row->status_babak1}}">
                                    <input type="hidden" name="end" value="end">
                                    <button class="btn btn-danger">Akhiri</button>
                                </form>
                                @elseif('sudah')
                                <div class="bg-success text-light">Selesai</div>
                                @endif
                            </td>
                            <td class="align-middle text-center">
                                @if($row->status_pertandingan == 'belum')
                                Belum Berlangsung
                                @elseif($row->status_pertandingan == 'sedang')
                                Sedang Berlangsung
                                @elseif($row->status_pertandingan == 'sudah')
                                Sudah Berlangsung
                                @endif
                            </td>
                            <td class="align-middle text-center">
                                @if($row->status_pertandingan == 'belum' and
                                    $row->posisi->team1_p001 == null and
                                    $row->posisi->team1_p002 == null and
                                    $row->posisi->team1_p003 == null and
                                    $row->posisi->team1_p004 == null and
                                    $row->posisi->team1_p005 == null and
                                    $row->posisi->team1_p006 == null and
                                    $row->posisi->team1_p007 == null and
                                    $row->posisi->team1_p008 == null and
                                    $row->posisi->team1_p009 == null and
                                    $row->posisi->team1_p010 == null and
                                    $row->posisi->team1_p011 == null and
                                    $row->posisi->team2_p001 == null and
                                    $row->posisi->team2_p002 == null and
                                    $row->posisi->team2_p003 == null and
                                    $row->posisi->team2_p004 == null and
                                    $row->posisi->team2_p005 == null and
                                    $row->posisi->team2_p006 == null and
                                    $row->posisi->team2_p007 == null and
                                    $row->posisi->team2_p008 == null and
                                    $row->posisi->team2_p009 == null and
                                    $row->posisi->team2_p010 == null and
                                    $row->posisi->team2_p011 == null )
                                <div class="row">
                                    <a href="/admin/edit_jadwalfunfootball/{{$row->id_pertandingan}}"
                                        class="btn btn-warning mr-1" data-toggle="tooltip" data-placement="top"
                                        title="Ubah!"><i class="fas fa-edit"></i></a>
                                    <form action="/admin/jadwalfunfootball/{{$row->id_pertandingan}}" class="d-inline"
                                        method="post"
                                        onclick="return confirm('Apakah anda ingin menghapus jadwal pertandingan ini?!')">
                                        @method('delete')
                                        @csrf
                                        <button class="btn btn-danger" data-toggle="tooltip" title="Hapus!"><i
                                                class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                                @else
                                Lock
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- dashboard -->

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Data Admin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="/admin/jadwal_funfootball" method="POST" enctype="multipart/form-data">
                    @csrf
                    <table class="table">
                        <tr>
                            <td>Tanggal</td>
                            <td>:</td>
                            <td>
                                <input type="date" name="tanggal"
                                    class="form-control @error ('tanggal') is-invalid @enderror"
                                    placeholder="Enter Tanggal" required autocomplete="tanggal" autofocus>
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
                                    class="form-control @error ('waktu') is-invalid @enderror" placeholder="Enter Waktu"
                                    required autocomplete="waktu" autofocus>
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
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="js/jadwalfunfootball.js"></script>
@endsection

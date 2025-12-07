@extends('templates.user')

@section('title','Fun Football')

@section('content')

<!-- dashboard -->
<div class="row">
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark" style="border-radius:15px;">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Jadwal Fun Football</div>
        </div>
        <div class="card shadow p-4 mb-5" style="border-radius:15px;">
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
            <div class="mb-2">Time : <p id="clock" class="d-inline"></p> <br></div>
            <div class="card shadow" style="background-color:mediumspringgreen; border-radius:15px;">
                <div class="mt-2 mb-2 ml-4 text-center" style="color: black; font-size:22px;">Token Anda Saat Ini |
                    Token Silver : {{Auth::user()->silver}} | Token Gold : {{Auth::user()->gold}}</div>
            </div>

            <br>

            <div class="row col-sm-6">
                <table>
                    <tr>
                        <td>Sort</td>
                        <td>:</td>
                        <td><input type="date" name="keyword_date" class="form-control"></td>
                        <td>
                            <select name="keyword" class="form-control" id="">
                                <option value="belum">Belum Berlangsung</option>
                                <option value="sedang">Sedang Berlangsung</option>
                                <option value="sudah">Sudah Berlangsung</option>
                            </select>
                        </td>
                    </tr>
                </table>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle  text-center" rowspan="2">No</th>
                            <th class="align-middle" rowspan="2">ID Pertandingan</th>
                            <th class="align-middle" rowspan="2">Tanggal</th>
                            <th class="align-middle" rowspan="2">Waktu</th>
                            <th class="align-middle" rowspan="2">Lapangan</th>
                            <th class="align-middle text-center" rowspan="2">Team I</th>
                            <th class="align-middle text-center" rowspan="2">Team II</th>
                            <th class="align-middle" rowspan="2">Durasi</th>
                            <th class="align-middle" rowspan="2">Wasit</th>
                            <th class="align-middle" rowspan="2">Posisi Anda</th>
                            <th class="align-middle  text-center" colspan="2">Babak I</th>
                            <th class="align-middle  text-center" colspan="2">Babak II</th>
                        </tr>
                        <tr>
                            <th class="align-middle">Waktu</th>
                            <th class="align-middle">Status</th>
                            <th class="align-middle">Waktu</th>
                            <th class="align-middle">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwalFunFootball as $row)
                        <tr>
                            <td class="align-middle text-center">{{$loop->iteration}}</td>
                            <td class="align-middle"><a href="/member/team_posisi/{{$row->id_team_posisi}}"
                                    style="text-decoration: none;color:black;">MSFC{{str_pad($row->id_pertandingan, 2, 0, STR_PAD_LEFT)}}{{\Carbon\Carbon::create($row->tanggal)->format('dmY')}}</a>
                            </td>
                            <td class="align-middle">{{\Carbon\Carbon::create($row->tanggal)->format('d/m/Y')}}</td>
                            <td class="align-middle">{{$row->waktu}}</td>
                            <td class="align-middle">{{$row->nama_lapangan}}</td>
                            <td class="align-middle">{{$row->nama_team_1}}</td>
                            <td class="align-middle">{{$row->nama_team_2}}</td>
                            <td class="align-middle">{{$row->durasi_pertandingan}}menit</td>
                            <td class="align-middle">{{$row->nama_wasit}}</td>
                            <td class="align-middle">{{$row->nama_wasit}}</td>
                            <td class="align-middle">{{$row->waktu_babak1}}</td>
                            <td class="align-middle">{{$row->status_babak1}}</td>
                            <td class="align-middle">{{$row->waktu_babak2}}</td>
                            <td class="align-middle">{{$row->status_babak2}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- dashboard -->

@endsection

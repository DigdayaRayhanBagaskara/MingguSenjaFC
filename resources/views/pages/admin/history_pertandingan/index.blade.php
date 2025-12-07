@extends('templates.admin')

@section('title','History Pertandingan')

@section('content')

<!-- dashboard -->
<div class="row">

    <div class="col-sm-12">

    </div>
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">History Pertandingan</div>
        </div>
        <div class="card shadow p-4">
            <div>Time : <p id="clock" class="d-inline"></p>
                <div class="ml-3 d-inline">
                    <a href="/admin/cetak_historypertandingan" target="blank"
                        class="card-link btn btn-info float-right">Cetak</a>
                </div>

            </div>
            <hr>
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle  text-center">No</th>
                            <th class="align-middle">ID Pertandingan</th>
                            <th class="align-middle">Tanggal</th>
                            <th class="align-middle">Waktu</th>
                            <th class="align-middle">Lapangan</th>
                            <th class="align-middle">Team I</th>
                            <th class="align-middle">Team II</th>
                            <th class="align-middle">Durasi</th>
                            <th class="align-middle">Wasit</th>
                            <th class="align-middle">Score</th>
                            <th class="align-middle">Scorer Team I</th>
                            <th class="align-middle">Scorer Team II</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwalFunFootball as $row)
                        <tr>
                            <td class="align-middle text-center">{{$loop->iteration}}</td>
                            <td class="align-middle text-center">MSFC{{str_pad($row->id_pertandingan, '2', '0', STR_PAD_LEFT)}}{{\Carbon\Carbon::create($row->tanggal)->format('dmY')}}</td>
                            <td class="align-middle text-center">{{\Carbon\Carbon::create($row->tanggal)->format('d/m/Y')}}</td>
                            <td class="align-middle text-center">{{$row->waktu}}</td>
                            <td class="align-middle text-center">{{$row->nama_lapangan}}</td>
                            <td class="align-middle text-center">{{$row->nama_team_1}}</td>
                            <td class="align-middle text-center">{{$row->nama_team_2}}</td>
                            <td class="align-middle text-center">{{$row->durasi_pertandingan}}menit</td>
                            <td class="align-middle text-center">{{$row->nama_wasit}}</td>
                            <td class="align-middle text-center">
                            @php 
                                $sc_c = 0;
                                $sc2_c = 0;
                                $nama_team_1 = $row->nama_team_1;
                                $nama_team_2 = $row->nama_team_2;
                            @endphp
                            @foreach($row->scorer as $data)
                                @if($data->nama_team == $nama_team_1)
                                    @php $sc_c += 1 @endphp
                                @else
                                    @php $sc2_c += 1 @endphp
                                @endif
                            @endforeach
                            {{$sc_c.' : '.$sc2_c}}
                            </td>
                            <td class="align-middle text-center">
                            @foreach($row->scorer as $data)
                                @if($data->nama_team == $nama_team_1)
                                    @php echo $data->username.',' @endphp
                                @endif
                                
                            @endforeach
                            </td>
                            <td class="align-middle text-center">
                            @foreach($row->scorer as $data)
                                @if($data->nama_team == $nama_team_2)
                                    @php echo $data->username.',' @endphp
                                @endif
                                
                            @endforeach
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div style="border-radius:15px;" class="card shadow bg-dark mt-2">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Top Scorer</div>
        </div>
        <div style="border-radius:15px;" class="card shadow p-4">
            <div class="table-responsive">
            <table class="table" id="dataTable">
                <thead class="thead-dark">
                    <tr>
                        <th class="align-middle  text-center">No</th>
                        <th class="align-middle">Username</th>
                        <th class="align-middle">Total Goal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="align-middle text-center">1</td>
                        <td class="align-middle">{{$top_scorer->username}}</td>
                        <td class="align-middle">{{$total_scorer}}</td>
                    </tr>
                </tbody>
            </table>
            </div>
        </div>
    </div>

</div>
<!-- dashboard -->

@endsection

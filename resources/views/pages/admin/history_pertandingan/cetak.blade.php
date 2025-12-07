<!doctype html>
<html lang="en">

<head>
    <base href="http://minggusenjafc.test/backend/">
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <title>History Pertandingan</title>
</head>

<body>

    <div class="header text-center">
        <h4>Data History Pertandingan</h4>
        <h4>Minggu Senja FC</h4>
        <hr>
    </div>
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
                    <th class="align-middle  text-center" colspan="2">Babak I</th>
                    <th class="align-middle  text-center" colspan="2">Babak II</th>
                    <th class="align-middle  text-center" rowspan="2">Status Pertandingan</th>
                </tr>
                <tr>
                    <th class="align-middle text-center">Waktu</th>
                    <th class="align-middle text-center">Status</th>
                    <th class="align-middle text-center">Waktu</th>
                    <th class="align-middle text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jadwalFunFootball as $row)
                <tr>
                    <td class="align-middle text-center">{{$loop->iteration}}</td>
                    <td class="align-middle text-center">MSFC{{$row->id_pertandingan}}{{\Carbon\Carbon::create($row->tanggal)->format('dmY')}}</td>
                    <td class="align-middle text-center">{{\Carbon\Carbon::create($row->tanggal)->format('d/m/Y')}}</td>
                    <td class="align-middle text-center">{{$row->waktu}}</td>
                    <td class="align-middle text-center">{{$row->nama_lapangan}}</td>
                    <td class="align-middle text-center">{{$row->nama_team_1}}</td>
                    <td class="align-middle text-center">{{$row->nama_team_2}}</td>
                    <td class="align-middle text-center">{{$row->durasi_pertandingan}} Menit</td>
                    <td class="align-middle text-center">{{$row->nama_wasit}}</td>
                    <td class="align-middle text-center">{{$row->waktu_babak1}}</td>
                    <td class="align-middle text-center">{{$row->status_babak1}}</td>
                    <td class="align-middle text-center">{{$row->status_babak2}}</td>
                    <td class="align-middle text-center">{{$row->status_babak2}}</td>
                    <td class="align-middle text-center">
                    @if($row->status_pertandingan == 'belum')
                                Belum Berlangsung
                                @elseif($row->status_pertandingan == 'sedang')
                                Sedang Berlangsung
                                @elseif($row->status_pertandingan == 'sudah')
                                Sudah Berlangsung
                                @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        <div class="float-right mt-3 mr-5">
            <p>Pekanbaru, {{date('H:i:s, D | d F Y')}}</p>
        </div>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"
        integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous">
    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"
        integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous">
    </script>
</body>

</html>

<!doctype html>
<html lang="en">

<head>
    <base href="http://minggusenjafc.test/backend/">
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <title>Partisipasi Member</title>
</head>

<body>

    <div class="header text-center">
        <h4>Data Partisipasi Member</h4>
        <h4>Minggu Senja FC</h4>
        <hr>
    </div>
    <div class="table-responsive">
        <table class="table" id="dataTable">
            <thead class="thead-dark">
                <tr>
                    <th class="align-middle text-center">No</th>
                    <th class="align-middle text-center">Waktu Pendaftaran</th>
                    <th class="align-middle text-center">Username</th>
                    <th class="align-middle text-center">Metode Pembayaran</th>
                    <th class="align-middle text-center">Total Pembayaran</th>
                    <th class="align-middle text-center">Bukti Pembayaran</th>
                    <th class="align-middle text-center">Token Silver</th>
                    <th class="align-middle text-center">Token Gold</th>
                    <th class="align-middle text-center">Konfirmasi Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($partisipasiMember as $row)
                <tr>
                    <td class="align-middle text-center">{{$loop->iteration}}</td>
                    <td class="align-middle text-center">{{$row->waktu_partisipasi}} |
                        {{$row->hari_partisipasi}},
                        {{$row->tanggal_partisipasi}}</td>
                    <td class="align-middle text-center">{{$row->username}}</td>
                    <td class="align-middle text-center">{{$row->metode_pembayaran}}</td>
                    <td class="align-middle text-center">{{$row->nominal_pembayaran}}</td>
                    <td class="align-middle text-center"><img src="{{Storage::url($row->bukti_pembayaran)}}"
                            style="width: 70px;" alt=""></td>
                    <td class="align-middle text-center">{{$row->silver}}</td>
                    <td class="align-middle text-center">{{$row->gold}}</td>
                    <td class="align-middle text-center">{{$row->status_pembayaran}}</td>
                </tr>
            </tbody>
        </table>
        <br>
        <div class="float-right mt-3 mr-5">
            <p>Pekanbaru, {{date('H:i:s, D | d F Y')}}</p>
        </div>
        @endforeach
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

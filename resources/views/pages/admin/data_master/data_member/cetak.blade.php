<!doctype html>
<html lang="en">

<head>
    <base href="http://minggusenjafc.test/backend/">
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <title>Data Member</title>
</head>

<body>

    <div class="header text-center">
        <h4>Data Member</h4>
        <h4>Minggu Senja FC</h4>
        <hr>
    </div>
    <div class="table-responsive">
        <table class="table" id="dataTable">
        <thead class="thead-dark">
                        <tr>
                            <th class="align-middle  text-center">No</th>
                            <th class="align-middle text-center">User ID</th>
                            <th class="align-middle text-center">Nama</th>
                            <th class="align-middle text-center">Tempat/ Tanggal Lahir</th>
                            <th class="align-middle text-center">Alamat</th>
                            <th class="align-middle text-center">No. Whatsapp</th>
                            <th class="align-middle text-center">@Instagram</th>
                            <th class="align-middle text-center">Email</th>
                            <th class="align-middle text-center">Usermame</th>
                            <th class="align-middle text-center">Password</th>
                            <th class="align-middle text-center">Foto</th>
                            <th class="align-middle text-center">Aktivasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($member as $row)
                        <tr>
                            <td class="align-middle text-center">1 </td>
                            <td class="align-middle text-center">MBR2021{{str_pad($row->id_users, 3, 0,STR_PAD_LEFT)}}</td>
                            <td class="align-middle text-center">{{$row->name}}</td>
                            <td class="align-middle text-center">
                                {{$row->tempat_lahir}} /
                                {{\Carbon\Carbon::create($row->tanggal_lahir)->format('d F Y')}}
                            </td>
                            <td class="align-middle text-center">{{$row->alamat}}</td>
                            <td class="align-middle text-center">{{$row->no_whatsapp}}</td>
                            <td class="align-middle text-center">{{$row->instagram}}</td>
                            <td class="align-middle text-center">{{$row->email}}</td>
                            <td class="align-middle text-center">{{$row->username}}</td>
                            <td class="align-middle text-center">********</td>
                            <td class="align-middle text-center "><img src="{{Storage::url($row->foto)}}" class="rounded-circle"
                                    style="width: 100px; height:100px;" alt=""></td>
                            <td class="align-middle text-center">
                                @if($row->aktivasi == 'Y')
                                Aktif
                                @else
                                Non-Aktif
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

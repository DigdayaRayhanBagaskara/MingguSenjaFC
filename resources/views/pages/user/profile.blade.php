@extends('templates.user')

@section('title','Profile Member')

@section('content')
<div class="row">
    <div class="col-md-12" style="margin-top: 10px;">
        <div style="border-radius: 15px;" class="card shadow bg-dark text-center">
            <div class="mt-2 mb-2 ml-4 " style="color: white; font-size:22px;">Profile Member</div>
        </div>
        <div style="border-radius: 15px;" class="card p-4 shadow mb-3">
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
            <form action="/member/profile_member/{{Auth::user()->id_users}}" method="POST"
                enctype="multipart/form-data">
                @method('patch')
                @csrf
                <div class="row">
                    <div class="col-sm-8">
                        <table>
                            <tr>
                                <td>Nama Lengkap</td>
                                <td>: &nbsp;</td>
                                <td colspan="2">

                                    <input type="hidden" name="id_users"
                                        class="form-control @error ('id_users') is-invalid @enderror"
                                        value="{{Auth::user()->id_users}}">

                                    <input type="text" name="name"
                                        class="form-control @error ('name') is-invalid @enderror"
                                        value="{{Auth::user()->name}}" placeholder="Enter Nama Lengkap" required
                                        autocomplete="name" autofocus>

                                    <div class="invalid-feedback">
                                        Tolong masukkan Nama Lengkap nya!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Tempat/Tanggal Lahir</td>
                                <td>: &nbsp;</td>
                                <td>
                                    <input type="text" name="tempat_lahir"
                                        class="form-control @error ('tempat_lahir') is-invalid @enderror"
                                        value="{{Auth::user()->tempat_lahir}}" placeholder="Enter Tempat Lahir" required
                                        autocomplete="tempat_lahir" autofocus>

                                    <div class="invalid-feedback">
                                        Tolong masukkan Tempat Lahir nya!
                                    </div>
                                </td>
                                <td>
                                    <input type="date" name="tanggal_lahir"
                                        class="form-control @error ('tanggal_lahir') is-invalid @enderror"
                                        value="{{Auth::user()->tanggal_lahir}}" placeholder="Enter Tanggal Lahir"
                                        required autocomplete="tanggal_lahir" autofocus>

                                    <div class="invalid-feedback">
                                        Tolong masukkan Tanggal Lahir nya!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Alamat</td>
                                <td>: &nbsp;</td>
                                <td colspan="2">
                                    <input type="text" name="alamat"
                                        class="form-control @error ('alamat') is-invalid @enderror"
                                        value="{{Auth::user()->alamat}}" placeholder="Enter Alamat" required
                                        autocomplete="alamat" autofocus>

                                    <div class="invalid-feedback">
                                        Tolong masukkan Alamat nya!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>No. Whatsapp</td>
                                <td>: &nbsp;</td>
                                <td colspan="2">
                                    <input type="text" name="no_whatsapp"
                                        class="form-control @error ('no_whatsapp') is-invalid @enderror"
                                        value="{{Auth::user()->no_whatsapp}}" maxlength="13"
                                        placeholder="Enter No. Whatsapp" required autocomplete="no_whatsapp" autofocus>

                                    <div class="invalid-feedback">
                                        Tolong masukkan No. Whatsapp nya!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>@Instagram</td>
                                <td>: &nbsp;</td>
                                <td colspan="2">
                                    <input type="text" name="instagram"
                                        class="form-control @error ('instagram') is-invalid @enderror"
                                        value="{{Auth::user()->instagram}}" maxlength="13"
                                        placeholder="Enter @Instagram" autocomplete="instagram" autofocus>

                                    <div class="invalid-feedback">
                                        Tolong masukkan @Instagram nya!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td>: &nbsp;</td>
                                <td colspan="2">
                                    <input type="email" name="email"
                                        class="form-control @error ('email') is-invalid @enderror"
                                        value="{{Auth::user()->email}}" placeholder="Enter Email" required
                                        autocomplete="email" autofocus>

                                    <div class="invalid-feedback">

                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Username</td>
                                <td>: &nbsp;</td>
                                <td colspan="2">{{Auth::user()->username}}</td>
                            </tr>
                            <tr>
                                <td>Password</td>
                                <td>: &nbsp;</td>
                                <td colspan="2"><input type="password" name="password" class="form-control"
                                        value="{{Auth::user()->password}}"></td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    <hr>
                                </td>
                            </tr>
                            <tr>
                                <td>Re-type Password</td>
                                <td>: &nbsp; </td>
                                <td colspan="2">
                                    <input type="password" name="retype_password"
                                        class="form-control @error ('retype_password') is-invalid @enderror" autofocus>
                                    <div class="invalid-feedback">
                                        Minimal Password harus 8 karakter!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Confirm Re-type Password</td>
                                <td>: &nbsp; </td>
                                <td colspan="2">
                                    <input type="password" name="confirm_retype_password"
                                        class="form-control @error ('retype_password') is-invalid @enderror" autofocus>
                                    <div class="invalid-feedback">
                                        Confirmasi Password tidak sesuai!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><br></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="text-center"><button type="submit" class="btn btn-primary">Simpan</button>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-sm-4">
                        <div class="d-inline">
                            <img src="{{Storage::url(Auth::user()->foto)}}" style="width: 300px; height:300px; "
                                class="card-img-top rounded-circle" alt="..."><br>
                            <table style=" margin-top:40px; ">
                                <tr>
                                    <td>Foto</td>
                                    <td>: &nbsp;</td>
                                    <td colspan="2">
                                        <input type="file" name="foto"
                                            class="form-control @error ('foto') is-invalid @enderror" autofocus>
                                        <div class="invalid-feedback">
                                            Mohon periksa kembali ukuran dan format file Foto!
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3">
                                        <p class="mt-1" style="color: red; font-style:italic; font-size: 13px;">* Foto
                                            Prof
                                            harus berformat JPG, JPEG, PNG! Max-size:500kb</p>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div style="border-radius: 15px;" class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;"> History Pertandingan Member</div>
        </div>
        <div style="border-radius: 15px;" class="card shadow p-4">
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle text-center">No</th>
                            <th class="align-middle text-center">ID Pertandingan</th>
                            <th class="align-middle text-center">Token</th>
                            <th class="align-middle text-center">Posisi</th>
                            <th class="align-middle text-center">Tanggal</th>
                            <th class="align-middle text-center">Waktu</th>
                            <th class="align-middle text-center">Nama Lapangan</th>
                            <th class="align-middle text-center">Team I</th>
                            <th class="align-middle text-center">Team II</th>
                            <th class="align-middle text-center">Durasi</th>
                            <th class="align-middle text-center">Nama Wasit</th>
                            <th class="align-middle text-center">Score</th>
                            <th class="align-middle text-center">Scorer Team I</th>
                            <th class="align-middle text-center">Scorer Team II</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                            <tr>
                                <td class="align-middle text-center">{{$loop->iteration}}</td>
                                <td class="align-middle text-center">MSFC{{str_pad($row[0]->id_pertandingan, 2, 0, STR_PAD_LEFT)}}{{\Carbon\Carbon::create($row[0]->tanggal)->format('dmY')}}</td>
                                <td class="align-middle text-center">{{$row[0]->lapangan->jenis_token}}</td>
                                <td class="align-middle text-center"></td>
                                <td class="align-middle text-center">{{$row[0]->tanggal}}</td>
                                <td class="align-middle text-center">{{$row[0]->waktu}}</td>
                                <td class="align-middle text-center">{{$row[0]->nama_lapangan}}</td>
                                <td class="align-middle text-center">{{$row[0]->nama_team_1}}</td>
                                <td class="align-middle text-center">{{$row[0]->nama_team_2}}</td>
                                <td class="align-middle text-center">{{$row[0]->durasi_pertandingan}}menit</td>
                                <td class="align-middle text-center">{{$row[0]->nama_wasit}}</td>
                                <td class="align-middle text-center"></td>
                                <td class="align-middle text-center"></td>
                                <td class="align-middle text-center"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

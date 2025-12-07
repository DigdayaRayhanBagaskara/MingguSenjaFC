@extends('templates.admin')

@section('title','Data Member')

@section('content')

<!-- dashboard -->
<div class="row">
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 text-center" style="color: white; font-size:22px;">Data Member - Edit</div>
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
            <form action="/admin/edit_datamember/update/{{$user->id_users}}" method="POST" enctype="multipart/form-data">
                @method('patch')
                @csrf
                <div class="row">
                    <div class="col-sm-8">
                        <div class="card-body">
                            <hr>
                            <table class="text-black-100">
                                <tr>
                                    <td>Nama Lengkap</td>
                                    <td>: &nbsp</td>
                                    <td colspan="2">

                                        <input type="hidden" name="id_users"
                                            class="form-control @error ('id_users') is-invalid @enderror"
                                            value="{{$user->id_users}}">

                                        <input type="text" name="name"
                                            class="form-control @error ('name') is-invalid @enderror"
                                            value="{{$user->name}}" placeholder="Enter Nama Lengkap" required
                                            autocomplete="name" autofocus>

                                        <div class="invalid-feedback">
                                            Tolong masukkan Nama Lengkap nya!
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Tempat/Tanggal Lahir</td>
                                    <td>: &nbsp</td>
                                    <td>
                                        <input type="text" name="tempat_lahir"
                                            class="form-control @error ('tempat_lahir') is-invalid @enderror"
                                            value="{{$user->tempat_lahir}}" placeholder="Enter Tempat Lahir" required
                                            autocomplete="tempat_lahir" autofocus>

                                        <div class="invalid-feedback">
                                            Tolong masukkan Tempat Lahir nya!
                                        </div>
                                    </td>
                                    <td>
                                        <input type="date" name="tanggal_lahir"
                                            class="form-control @error ('tanggal_lahir') is-invalid @enderror"
                                            value="{{$user->tanggal_lahir}}" placeholder="Enter Tanggal Lahir" required
                                            autocomplete="tanggal_lahir" autofocus>

                                        <div class="invalid-feedback">
                                            Tolong masukkan Tanggal Lahir nya!
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Alamat</td>
                                    <td>: &nbsp</td>
                                    <td colspan="2">
                                        <input type="text" name="alamat"
                                            class="form-control @error ('alamat') is-invalid @enderror"
                                            value="{{$user->alamat}}" placeholder="Enter Alamat" required
                                            autocomplete="alamat" autofocus>

                                        <div class="invalid-feedback">
                                            Tolong masukkan Alamat nya!
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>No. Whatsapp</td>
                                    <td>: &nbsp</td>
                                    <td colspan="2">
                                        <input type="text" name="no_whatsapp"
                                            class="form-control @error ('no_whatsapp') is-invalid @enderror"
                                            value="{{$user->no_whatsapp}}" maxlength="13"
                                            placeholder="Enter No. Whatsapp" required autocomplete="no_whatsapp"
                                            autofocus>

                                        <div class="invalid-feedback">
                                            Tolong masukkan No. Whatsapp nya!
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>@Instagram</td>
                                    <td>: &nbsp</td>
                                    <td colspan="2">
                                        <input type="text" name="instagram"
                                            class="form-control @error ('instagram') is-invalid @enderror"
                                            value="{{$user->instagram}}" maxlength="13" placeholder="Enter @Instagram"
                                            autocomplete="instagram" autofocus>

                                        <div class="invalid-feedback">
                                            Tolong masukkan @Instagram nya!
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>: &nbsp</td>
                                    <td colspan="2">
                                        <input type="email" name="email"
                                            class="form-control @error ('email') is-invalid @enderror"
                                            value="{{$user->email}}" placeholder="Enter Email" required
                                            autocomplete="email" autofocus>

                                        <div class="invalid-feedback">

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Username</td>
                                    <td>: &nbsp</td>
                                    <td colspan="2">{{$user->username}}</td>
                                </tr>
                                <tr>
                                    <td>Password</td>
                                    <td>: &nbsp</td>
                                    <td colspan="2"><input type="password" name="password" class="form-control"
                                            value="{{$user->password}}"></td>
                                </tr>
                                <tr>
                                    <td>Foto</td>
                                    <td>: &nbsp</td>
                                    <td colspan="2">
                                        <input type="file" name="foto"
                                            class="form-control @error ('foto') is-invalid @enderror" autofocus>
                                        <div class="invalid-feedback">
                                            Mohon periksa kembali ukuran dan format file Foto!
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td colspan="2">
                                        <p class="mt-1" style="color: red; font-style:italic; font-size: 13px;">* Foto
                                            Prof
                                            harus berformat JPG, JPEG, PNG! Max-size:500kb</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <hr>
                                    </td>
                                    <td>
                                        <hr>
                                    </td>
                                    <td>
                                        <hr>
                                    </td>
                                    <td>
                                        <hr>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Re-type Password</td>
                                    <td>: &nbsp </td>
                                    <td colspan="2">
                                        <input type="password" name="retype_password"
                                            class="form-control @error ('retype_password') is-invalid @enderror"
                                            autofocus>
                                        <div class="invalid-feedback">
                                            Minimal Password harus 8 karakter!
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Confirm Re-type Password</td>
                                    <td>: &nbsp </td>
                                    <td colspan="2">
                                        <input type="password" name="confirm_retype_password"
                                            class="form-control @error ('retype_password') is-invalid @enderror"
                                            autofocus>
                                        <div class="invalid-feedback">
                                            Confirmasi Password tidak sesuai!
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-sm-4" style="margin-top: 60px;">
                        <div class="d-inline">
                            <img src="{{Storage::url($user->foto)}}" style="width: 300px; height:300px; "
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
                <div class="card-body text-center">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="/admin/data_member" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- dashboard -->

@endsection

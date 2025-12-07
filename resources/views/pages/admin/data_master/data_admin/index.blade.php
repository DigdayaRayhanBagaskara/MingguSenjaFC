@extends('templates.admin')

@section('title','Data Admin')

@section('content')

<!-- dashboard -->
<div class="row">

    <div class="col-sm-12">

    </div>
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Data Admin</div>
        </div>
        <div class="card shadow p-4">
            <div>Time : <p id="clock" class="d-inline"></p>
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
                <div class="ml-3 d-inline">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary float-right" data-toggle="modal"
                        data-target="#exampleModal">
                        + Tambah Admin
                    </button>
                    <a href="/admin/cetak_dataadmin/" target="blank"
                        class="card-link btn btn-info float-right mr-1">Cetak</a>
                </div>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle  text-center">No</th>
                            <th class="align-middle text-center">User ID</th>
                            <th class="align-middle text-center">Nama</th>
                            <th class="align-middle text-center">No. Whatsapp</th>
                            <th class="align-middle text-center">Email</th>
                            <th class="align-middle text-center">Usermame</th>
                            <th class="align-middle text-center">Password</th>
                            <th class="align-middle text-center">Foto</th>
                            <th class="align-middle text-center">Aktivasi</th>
                            <th class="align-middle text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="dataadmin">
                        @foreach($user as $row)
                        <tr>
                            <td class="align-middle text-center">1</td>
                            <td class="align-middle text-center">ADM{{str_pad($row->id_users, 3, 0,STR_PAD_LEFT)}}</td>
                            <td class="align-middle text-center">{{$row->name}}</td>
                            <td class="align-middle text-center">{{$row->no_whatsapp}}</td>
                            <td class="align-middle text-center">{{$row->email}}</td>
                            <td class="align-middle text-center">{{$row->username}}</td>
                            <td class="align-middle text-center">********</td>
                            <td class="align-middle text-center"><img src="{{Storage::url($row->foto)}}"
                                    class="rounded-circle" style="width: 100px; height:100px;" alt=""></td>
                            <td class="align-middle text-center">
                                @if($row->aktivasi == 'Y')
                                <form action="/admin/aktivasi/data_admin/{{$row->id_users}}" method="POST">
                                    @method('patch')
                                    @csrf
                                    <button class="btn btn-success"
                                        onclick="return confirm('Anda yakin ubah aktivasi?')">Y</button>
                                </form>
                                @else
                                <form action="/admin/aktivasi/data_admin/{{$row->id_users}}" method="POST">
                                    @method('patch')
                                    @csrf
                                    <button class="btn btn-danger"
                                        onclick="return confirm('Anda yakin ubah aktivasi?')">N</button>
                                </form>
                                @endif
                            </td>
                            <td class="align-middle">
                                <div class="row">
                                    <a href="/admin/edit_dataadmin/{{$row->id_users}}" class="btn btn-warning"
                                        data-toggle="tooltip" data-placement="top" title="Ubah!"><i
                                            class="fas fa-edit"></i></a>
                                    <form action="/admin/dataadmin/{{$row->id_users}}" method="post">
                                        @method('delete')
                                        @csrf
                                        <button class="btn btn-danger ml-1" type="submit" data-toggle="tooltip"
                                            title="Hapus!" onclick="return confirm('Yakin data ini ingin di hapus?')"><i
                                                class="fas fa-trash"></i></button>
                                    </form>
                                </div>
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
                <form action="/admin/data_admin" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <table class="">
                            <tr>
                                <td>Nama Lengkap</td>
                                <td class="align-middle">:&nbsp</td>
                                <td colspan="2">

                                    <input type="hidden" name="level"
                                        class="form-control @error ('level') is-invalid @enderror" value="admin">

                                    <input type="text" name="name"
                                        class="form-control @error ('name') is-invalid @enderror" value=""
                                        placeholder="Enter Nama Lengkap" required autocomplete="name" autofocus>

                                    <div class="invalid-feedback">
                                        Tolong masukkan Nama Lengkap nya!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>No. Whatsapp</td>
                                <td class="align-middle">:&nbsp</td>
                                <td colspan="2">
                                    <input type="text" name="no_whatsapp"
                                        class="form-control @error ('no_whatsapp') is-invalid @enderror" value=""
                                        maxlength="13" placeholder="Enter No. Whatsapp" required
                                        autocomplete="no_whatsapp" autofocus>

                                    <div class="invalid-feedback">
                                        Tolong masukkan No. Whatsapp nya!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td class="align-middle">:&nbsp</td>
                                <td colspan="2">
                                    <input type="email" name="email"
                                        class="form-control @error ('email') is-invalid @enderror" value=""
                                        placeholder="Enter Email" required autocomplete="email" autofocus>

                                    <div class="invalid-feedback">

                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Username</td>
                                <td class="align-middle">:&nbsp</td>
                                <td colspan="2">
                                    <input type="text" name="username"
                                        class="form-control @error ('username') is-invalid @enderror" value=""
                                        placeholder="Enter Username" required autocomplete="username" autofocus>

                                    <div class="invalid-feedback">
                                        Tolong masukkan Username nya!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td> Password</td>
                                <td class="align-middle">:&nbsp </td>
                                <td colspan="2">
                                    <input type="password" name="password"
                                        class="form-control @error ('password') is-invalid @enderror" autofocus required
                                        placeholder="Enter Password">
                                    <div class="invalid-feedback">
                                        Minimal Password harus 8 karakter!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Confirm Password</td>
                                <td class="align-middle">:&nbsp </td>
                                <td colspan="2">
                                    <input type="password" name="confirm_password"
                                        class="form-control @error ('confirm_password') is-invalid @enderror" required
                                        autofocus placeholder="Enter Confirm Password">
                                    <div class="invalid-feedback">
                                        Confirmasi Password tidak sesuai!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Foto</td>
                                <td class="align-middle">:&nbsp</td>
                                <td colspan="2">
                                    <input type="file" name="foto"
                                        class="form-control @error ('foto') is-invalid @enderror" required autofocus>
                                    <div class="invalid-feedback">
                                        Mohon periksa kembali ukuran dan format file Foto!
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td colspan="2">
                                    <p class="mt-1" style="color: red; font-style:italic; font-size: 13px;">*
                                        Foto Prof
                                        harus berformat JPG, JPEG, PNG! Max-size:500kb</p>
                                </td>
                            </tr>
                        </table>
                        <div class="card-body text-center">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@if($errors->any())
<script>
    $(document).ready(function () {
        $('#tambah').click();
    });

</script>
@endif
@endsection

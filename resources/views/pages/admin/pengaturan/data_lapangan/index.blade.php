@extends('templates.admin')

@section('title','Pengaturan - Data Lapangan')

@section('content')

<!-- dashboard -->
<div class="row">

    <div class="col-sm-12">

    </div>
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Pengaturan - Data Lapangan</div>
        </div>
        <div class="card shadow p-4">
            <div>Time : <p id="clock" class="d-inline"></p> <div class="ml-3 d-inline">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#exampleModal">
                        + Tambah Lapangan
                    </button>
                </div>

            </div>
            <hr>
            <div class="table-responsive">
            <table class="table" id="dataTable">
            <thead class="thead-dark">
                        <tr>
                            <th class="align-middle  text-center">No</th>
                            <th class="align-middle  text-center">ID Lapangan</th>
                            <th class="align-middle text-center">Nama Lapangan</th>
                            <th class="align-middle text-center">Jenis Token</th>
                            <th class="align-middle text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($dataLapangan as $row)
                        <tr>
                            <td class="align-middle text-center">{{$loop->iteration}}</td>
                            <td class="align-middle text-center">{{$row->id_lapangan}}</td>
                            <td class="align-middle text-center">{{$row->nama_lapangan}}</td>
                            <td class="align-middle text-center">{{$row->jenis_token}}</td>
                            <td class="align-middle text-center">
                                <a href="/admin/data_lapangan/{{$row->id_lapangan}}/edit" class="btn btn-warning" data-toggle="tooltip" data-placement="top"
                                    title="Ubah!"><i class="fas fa-edit"></i></a>
                                <form action="/admin/data_lapangan/{{$row->id_lapangan}}" class="d-inline" method="post"
                                    onclick="return confirm('Yakin data ini ingin di hapus?')">
                                    @method('delete')
                                    @csrf
                                    <button class="btn btn-danger" data-toggle="tooltip" title="Hapus!"><i
                                            class="fas fa-trash"></i></button>
                                </form>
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
                <h5 class="modal-title" id="exampleModalLabel">Tambah Lapangan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="/admin/data_lapangan">
                @csrf
                    <div class="form-group">
                        <label>Nama Lapangan</label>
                        <input type="text" name="nama_lapangan"
                            class="form-control @error ('nama_lapangan') is-invalid @enderror"
                            value="{{old('nama_lapangan')}}" required autofocus placeholder="Enter Nama Lapangan">
                        <div class="invalid-feedback">
                            Tolong masukkan Nama Lapangan nya!
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Jenis Token</label>
                        <select name="jenis_token" class="form-control"  class="form-control @error ('jenis_token') is-invalid @enderror"
                            value="{{old('jenis_token')}}" required autofocus placeholder="Enter Jenis Token">
                            <option value="Gold">Gold</option>
                            <option value="Silver">Silver</option>
                        </select>
                        <div class="invalid-feedback">
                            Tolong masukkan Jenis Token nya!
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

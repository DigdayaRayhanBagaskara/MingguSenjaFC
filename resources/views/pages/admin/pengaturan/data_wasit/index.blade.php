@extends('templates.admin')

@section('title','Pengaturan - Data Wasit')

@section('content')

<!-- dashboard -->
<div class="row">

    <div class="col-sm-12">

    </div>
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Pengaturan - Data Wasit</div>
        </div>
        <div class="card shadow p-4">
            <div>Time : <p id="clock" class="d-inline"></p> <div class="ml-3 d-inline">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#exampleModal">
                        + Tambah Wasit
                    </button>
                </div>

            </div>
            <hr>
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle  text-center">No</th>
                            <th class="align-middle text-center">ID Wasit</th>
                            <th class="align-middle text-center">Nama Wasit</th>
                            <th class="align-middle text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($dataWasit as $row)
                        <tr>
                            <td class="align-middle text-center">{{$loop->iteration}}</td>
                            <td class="align-middle text-center">{{$row->id_wasit}}</td>
                            <td class="align-middle text-center">{{$row->nama_wasit}}</td>
                            <td class="align-middle text-center">
                                <a href="/admin/data_wasit/{{$row->id_wasit}}/edit" class="btn btn-warning" data-toggle="tooltip" data-placement="top"
                                    title="Ubah!"><i class="fas fa-edit"></i></a>
                                <form action="/admin/data_wasit/{{$row->id_wasit}}" class="d-inline" method="post"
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
                <h5 class="modal-title" id="exampleModalLabel">Tambah Wasit</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/admin/data_wasit" method="post">
                @csrf
                    <div class="form-group">
                        <label>Nama Wasit</label>
                        <input type="text" name="nama_wasit"
                            class="form-control @error ('nama_wasit') is-invalid @enderror" value="{{old('nama_wasit')}}"
                            placeholder="Enter Nama Wasit">
                        <div class="invalid-feedback">
                            Tolong masukkan Nama Wasit nya!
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

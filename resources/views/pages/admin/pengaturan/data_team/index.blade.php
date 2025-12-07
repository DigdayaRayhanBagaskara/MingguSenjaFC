@extends('templates.admin')

@section('title','Pengaturan - Data Team')

@section('content')

<!-- dashboard -->
<div class="row">

    <div class="col-sm-12">

    </div>
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Pengaturan - Data Team</div>
        </div>
        <div class="card shadow p-4">
            <div>Time : <p id="clock" class="d-inline"></p>
                <div class="ml-3 d-inline">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary float-right" data-toggle="modal"
                        data-target="#exampleModal">
                        + Tambah Team
                    </button>
                </div>

            </div>
            <hr>
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle  text-center">No</th>
                            <th class="align-middle text-center">ID Team</th>
                            <th class="align-middle text-center">Nama Team</th>
                            <th class="align-middle text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataTeam as $row)
                        <tr>
                            <td class="align-middle text-center">{{$loop->iteration}}</td>
                            <td class="align-middle text-center">T{{str_pad($row->id_team, 3, 0, STR_PAD_LEFT)}}</td>
                            <td class="align-middle text-center">{{$row->nama_team}}</td>
                            <td class="align-middle text-center">
                                <a href="/admin/data_team/{{$row->id_team}}/edit" class="btn btn-warning"
                                    data-toggle="tooltip" data-placement="top" title="Ubah!"><i
                                        class="fas fa-edit"></i></a>
                                <form action="/admin/data_team/{{$row->id_team}}" class="d-inline" method="post"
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
        <div class="card shadow bg-dark mt-2">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Posisi Team</div>
        </div>
        <div class="card shadow p-4">
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle  text-center">No</th>
                            <th class="align-middle text-center">ID Posisi</th>
                            <th class="align-middle text-center">Posisi</th>
                            <th class="align-middle text-center">Keterangan</th>
                            <th class="align-middle text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataPosisi as $row)
                        <tr>
                            <td class="align-middle text-center">{{$loop->iteration}}</td>
                            <td class="align-middle text-center">P{{str_pad($row->id_posisi, 3, 0, STR_PAD_LEFT)}}</td>
                            <td class="align-middle text-center">{{$row->nama_posisi}}</td>
                            <form action="/admin/posisi/{{$row->id_posisi}}" method="post">
                                @method('patch')
                                @csrf
                                <td class="align-middle text-center">
                                    <input type="text" name="keterangan" required class="form-control" value="{{$row->keterangan}}">
                                </td>
                                <td class="align-middle text-center">
                                    <button type="submit" class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="Ubah!"><i class="fas fa-edit"></i></button>
                                </td>
                            </form>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <p class="mt-1" style="color: red; font-style:italic; font-size: 15px;">* Posisi Team hanya dapat diubah tidak
            dapat ditambahkan!</p>
    </div>

</div>
<!-- dashboard -->
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Team</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/admin/data_team" method="post">
                    @csrf
                    <div class="form-group">
                        <label>Nama Team</label>
                        <input type="text" name="nama_team"
                            class="form-control @error ('nama_team') is-invalid @enderror" value="{{old('nama_team')}}"
                            placeholder="Enter Nama Team">
                        <div class="invalid-feedback">
                            Tolong masukkan Nama Team nya!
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

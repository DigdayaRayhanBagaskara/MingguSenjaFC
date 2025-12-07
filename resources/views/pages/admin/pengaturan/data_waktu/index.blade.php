@extends('templates.admin')

@section('title','Pengaturan - Data Waktu')

@section('content')

<!-- dashboard -->
<div class="row">

    <div class="col-sm-12">

    </div>
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Pengaturan - Data Waktu(Durasi Permainan)</div>
        </div>
        <div class="card shadow p-4">
            <div>Time : <p id="clock" class="d-inline"></p> <div class="ml-3 d-inline">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#exampleModal">
                        + Tambah Waktu
                    </button>
                </div>

            </div>
            <hr>
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle  text-center">No</th>
                            <th class="align-middle text-center">ID Waktu</th>
                            <th class="align-middle text-center">Durasi Pertandingan</th>
                            <th class="align-middle text-center">Keterangan</th>
                            <th class="align-middle text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($dataWaktu as $row)
                        <tr>
                            <td class="align-middle text-center">{{$loop->iteration}}</td>
                            <td class="align-middle text-center">{{$row->id_durasi}}</td>
                            <td class="align-middle text-center">{{$row->durasi_pertandingan}}</td>
                            <td class="align-middle text-center">{{$row->durasi_pertandingan}} menit/babak</td>
                            <td class="align-middle text-center">
                                <a href="/admin/data_waktu/{{$row->id_durasi}}/edit" class="btn btn-warning" data-toggle="tooltip" data-placement="top"
                                    title="Ubah!"><i class="fas fa-edit"></i></a>
                                <form action="/admin/data_waktu/{{$row->id_durasi}}" class="d-inline" method="post"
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
                <h5 class="modal-title" id="exampleModalLabel">Tambah Waktu</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/admin/data_waktu" method="post">
                @csrf
                    <div class="form-group">
                        <label>Durasi Pertandingan</label>
                        <input type="text" name="durasi_pertandingan"
                            class="form-control @error ('durasi_pertandingan') is-invalid @enderror" value="{{old('durasi_pertandingan')}}"
                            placeholder="Enter Durasi Pertandingan">
                            <p class="mt-1" style="color: red; font-style:italic; font-size: 15px;">*Durasi dihitung per menit(/menit) | mis: tertulis 1 = 1 menit!</p>
                        <div class="invalid-feedback">
                            Tolong masukkan Durasi Pertandingan nya!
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

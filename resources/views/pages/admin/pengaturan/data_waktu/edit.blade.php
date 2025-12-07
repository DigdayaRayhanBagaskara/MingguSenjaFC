@extends('templates.admin')

@section('title','Pengaturan - Data Waktu')

@section('content')

<!-- dashboard -->
<div class="row">

    <div class="col-sm-12">

    </div>
    <div class="col-sm-4 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Pengaturan - Data Waktu(Durasi Permainan)
            </div>
        </div>
        <div class="card shadow p-4">
            <div class="col-md-12 card">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: black; font-size:22px;">Data Waktu - Edit
            </div>
            <form method="post" action="/admin/data_waktu/{{$dataWaktu->id_durasi}}">
                @method('patch')
                @csrf
                <div class="form-group">
                    <label>Nama Lapangan</label>
                    <input type="hidden" name="id_durasi"
                        class="form-control @error ('id_durasi') is-invalid @enderror"
                        value="{{$dataWaktu->id_durasi}}" placeholder="Enter Nama Lapangan">
                    <input type="text" name="durasi_pertandingan"
                        class="form-control @error ('durasi_pertandingan') is-invalid @enderror"
                        value="{{$dataWaktu->durasi_pertandingan}}" placeholder="Enter Nama Lapangan">
                    <div class="invalid-feedback">
                        Tolong masukkan Nama Lapangan nya!
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="/admin/data_waktu" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
            </div>
        </div>
    </div>

</div>
<!-- dashboard -->


@endsection

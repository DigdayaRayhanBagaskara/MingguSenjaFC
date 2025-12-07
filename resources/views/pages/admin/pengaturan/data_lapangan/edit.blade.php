@extends('templates.admin')

@section('title','Pengaturan - Data Lapangan')

@section('content')

<!-- dashboard -->
<div class="row">

    <div class="col-sm-12">

    </div>
    <div class="col-sm-4 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Pengaturan - Data Lapangan
            </div>
        </div>
        <div class="card shadow p-4">
            <div class="col-md-12 card">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: black; font-size:22px;">Data Lapangan - Edit
            </div>
            <form method="post" action="/admin/data_lapangan/{{$dataLapangan->id_lapangan}}">
                @method('patch')
                @csrf
                <div class="form-group">
                    <label>Nama Lapangan</label>
                    <input type="hidden" name="id_lapangan"
                        class="form-control @error ('id_lapangan') is-invalid @enderror"
                        value="{{$dataLapangan->id_lapangan}}" placeholder="Enter Nama Lapangan">
                    <input type="text" name="nama_lapangan"
                        class="form-control @error ('nama_lapangan') is-invalid @enderror"
                        value="{{$dataLapangan->nama_lapangan}}" placeholder="Enter Nama Lapangan">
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
                    <a href="/admin/data_lapangan" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>

@endsection

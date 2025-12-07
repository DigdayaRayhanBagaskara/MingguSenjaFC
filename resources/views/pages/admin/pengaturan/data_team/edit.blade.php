@extends('templates.admin')

@section('title','Pengaturan - Team')

@section('content')

<!-- dashboard -->
<div class="row">

    <div class="col-sm-12">

    </div>
    <div class="col-sm-4 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Pengaturan - Data Team
            </div>
        </div>
        <div class="card shadow p-4">
            <div class="col-md-12 card">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: black; font-size:22px;">Data Team - Edit
            </div>
            <form method="post" action="/admin/data_team/{{$dataTeam->id_team}}">
                @method('patch')
                @csrf
                <div class="form-group">
                    <label>Nama Team</label>
                    <input type="hidden" name="id_team"
                        class="form-control @error ('id_team') is-invalid @enderror"
                        value="{{$dataTeam->id_team}}" placeholder="Enter Nama Team">
                    <input type="text" name="nama_team"
                        class="form-control @error ('nama_team') is-invalid @enderror"
                        value="{{$dataTeam->nama_team}}" placeholder="Enter Nama Team">
                    <div class="invalid-feedback">
                        Tolong masukkan Nama Team nya!
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="/admin/data_team" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
            </div>
        </div>
    </div>

</div>
<!-- dashboard -->


@endsection

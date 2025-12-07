@extends('templates.admin')

@section('title','Partisipasi Member')

@section('content')

<!-- dashboard -->
<div class="row">

    <div class="col-sm-12">

    </div>
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark" style="border-radius: 15px;">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Data Pendaftaran Partisipasi
                Member</div>
        </div>
        <div class="card shadow p-4 mb-3" style="border-radius: 15px;">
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
            <div class="mt-2">Time : <p id="clock" class="d-inline"></p>
                <a href="/admin/cetak_partisipasimember" target="blank" class="btn btn-info float-right ml-1">Cetak</a>
                <table>
                    <tr>
                        <td>Sort</td>
                        <td>:</td>
                        <td><input type="date" name="keyword_date" id="date_partisipasi" class="form-control"></td>
                        <td>
                            <select name="keyword" class="form-control" id="select_partisipasi">
                                <option value="diterima">Diterima</option>
                                <option value="ditolak">Ditolak</option>
                                <option value="diproses">Diproses</option>
                            </select>
                        </td>
                    </tr>
                </table>
            </div>

            <hr>
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle text-center">No</th>
                            <th class="align-middle text-center">Waktu Pendaftaran</th>
                            <th class="align-middle text-center">Username</th>
                            <th class="align-middle text-center">Metode Pembayaran</th>
                            <th class="align-middle text-center">Total Pembayaran</th>
                            <th class="align-middle text-center">Bukti Pembayaran</th>
                            <th class="align-middle text-center">Token Silver</th>
                            <th class="align-middle text-center">Token Gold</th>
                            <th class="align-middle text-center">Konfirmasi Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody id="datapartisipasi">
                        @foreach($partisipasiMember as $row)
                        <tr>
                            <td class="align-middle text-center">{{$loop->iteration}}</td>
                            <td class="align-middle text-center">{{$row->waktu_partisipasi}} |
                                {{$row->hari_partisipasi}},
                                {{$row->tanggal_partisipasi}}</td>
                            <td class="align-middle text-center">{{$row->username}}</td>
                            <td class="align-middle text-center">{{$row->metode_pembayaran}}</td>
                            <td class="align-middle text-center">{{$row->nominal_pembayaran}}</td>
                            <td class="align-middle text-center"><img src="{{Storage::url($row->bukti_pembayaran)}}"
                                    style="width: 70px;" alt=""></td>
                            <td class="align-middle text-center">{{$row->silver}}</td>
                            <td class="align-middle text-center">{{$row->gold}}</td>
                            <td class="align-middle text-center">
                                <div class="row">
                                    <form action="/admin/partisipasi_member/{{$row->id_partisipasi}}"
                                        onclick="return confirm('Apakah anda yakin pembayaran ini akan dikonfirmasi?')"
                                        method="post" enctype="multipart/form-data">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="id_partisipasi" value="{{$row->id_partisipasi}}">
                                        <input type="hidden" name="username" value="{{$row->username}}">
                                        <input type="hidden" name="ya" value="ya">
                                        @if($row->status_pembayaran == 'diproses')
                                        <button type="submit" class="btn btn-success">Ya</button>
                                    </form>
                                    <form action="/admin/partisipasi_member/{{$row->id_partisipasi}}"
                                        onclick="return confirm('Apakah anda yakin pembayaran ini tidak dikonfirmasi?')"
                                        method="post">
                                        @method('patch')
                                        @csrf
                                        <input type="hidden" name="id_partisipasi" value="{{$row->id_partisipasi}}">
                                        <input type="hidden" name="tidak" id="" value="tidak">
                                        <button type="" class="btn btn-danger d-inline ml-1">Tidak</button>
                                        @else
                                    </form>
                                </div>
                                <div class="text-center">{{$row->status_pembayaran}}</div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card shadow bg-dark mt-2" style="border-radius: 15px;">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">INFORMASI PENDAFTARAN</div>
        </div>
        <div class="card shadow p-4" style="border-radius: 15px;">
            <table>
                <tr>
                    <td>Total Pendaftaran</td>
                    <td>: {{$total_pendaftaran}}</td>
                    <td>(Rp. {{$total}})</td>
                </tr>
                <tr>
                    <td>Sudah Dikonfirmasi</td>
                    <td>: {{$sudah_konfirmasi}}</td>
                    <td>(Rp. {{$diterima}})</td>
                </tr>
                <tr>
                    <td>Tidak Dikonfirmasi</td>
                    <td>: {{$tidak_konfirmasi}}</td>
                    <td>(Rp. {{$ditolak}})</td>
                </tr>
                <tr>
                    <td>Belum Dikonfirmasi</td>
                    <td>: {{$belum_konfirmasi}}</td>
                    <td>(Rp. {{$diproses}})</td>
                </tr>
            </table>
        </div>
    </div>

</div>
<!-- dashboard -->
<script src="js/partisipasiadmin.js"></script>

@endsection

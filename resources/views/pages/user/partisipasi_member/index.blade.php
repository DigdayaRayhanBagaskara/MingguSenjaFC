@extends('templates.user')

@section('title','Partisipasi Member')

@section('content')

<!-- dashboard -->
<div class="row">
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark" style=" border-radius:15px;">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Partisipasi Member</div>
        </div>
        <div class="card shadow p-4" style=" border-radius:15px;">
            <div>Time : <p id="clock" class="d-inline"></p></div>
            <div class="card shadow mb-1" style="background-color:mediumspringgreen; border-radius:15px">
                <div class="mt-2 mb-2 ml-4 text-center" style="color: black; font-size:22px;">Token Anda Saat Ini |
                    Token Silver : {{Auth::user()->silver}} | Token Gold : {{Auth::user()->gold}}</div>
            </div>
            <div class="justify-content-center d-flex">
                <div class="card shadow p-3" style=" border-radius:15px; width: 1050px">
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
                    <div class="row" style="padding-left:253px;">
                        <form action="/member/partisipasi_member" method="post" enctype="multipart/form-data">
                            @csrf
                            <table>
                                <tr>
                                    <td style="color:black; font-size:20px"><b>Tambahkan Token</b></td>
                                </tr>
                                <tr>
                                    <td>Username</td>
                                    <td>: &nbsp</td>
                                    <td>{{Auth::user()->username}}
                                        <input type="hidden" name="username" value="{{Auth::user()->username}}">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pilih Jenis Token</td>
                                    <td>: &nbsp</td>
                                    <td>
                                        <select name="token" class="form-control" autofocus>
                                            <option value="silver">Token Silver</option>
                                            <option value="gold">Token Gold</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jumlah Token</td>
                                    <td>: &nbsp</td>
                                    <td>
                                        <input type="number" name="jumlah_token"
                                            class="form-control @error ('jumlah_token') is-invalid @enderror"
                                            value="{{old('jumlah_token')}}" required autocomplete="jumlah_token
                                    " placeholder="Enter Jumlah Token" autofocus>
                                        <div class="invalid-feedback">
                                            Mohon periksa kembali ukuran dan format file Bukti Pembayaran! <br>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nominal Pembayaran</td>
                                    <td>: &nbsp</td>
                                    <td>
                                        <input type="number" name="nominal_pembayaran"
                                            class="form-control @error ('nominal_pembayaran') is-invalid @enderror"
                                            value="{{old('nominal_pembayaran')}}" required autocomplete="nominal_pembayaran
                                    " placeholder="Enter Nominal Pembayaran" autofocus>
                                        <div class="invalid-feedback">
                                            Mohon periksa kembali ukuran dan format file Bukti Pembayaran! <br>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <p class="mt-1" style="color: red; font-style:italic; font-size: 13px;">* Token
                                            Silver : Rp. 40.000,- | Token Gold Rp. 140.000,-</p>
                                    </td>
                                </tr>
                                <tr>

                                    <td>Metode Pembayaran</td>
                                    <td>: &nbsp</td>
                                    <td>
                                        <select name="metode_pembayaran" class="form-control" name="metode_pembayaran"
                                            class="form-control @error ('metode_pembayaran') is-invalid @enderror"
                                            autofocus>
                                            <option value="pembayaran_online">Shoppe-Pay</option>
                                            <option value="pembayaran_online">Go-Pay</option>
                                            <option value="pembayaran_online">Ovo</option>
                                            <option value="pembayaran_online">Bank BCA - a.n Mustian Wahidi : 0590521523</option>
                                        </select>
                                        <div class="invalid-feedback">
                                            Tolong masukkan Metode Pembayaran nya!
                                        </div>
                                    </td>
                                </tr>
                                <tr></tr>
                                <tr>
                                    <td>Bukti Pembayaran</td>
                                    <td>: &nbsp</td>
                                    <td>
                                        <input type="file" name="bukti_pembayaran"
                                            class="form-control @error ('bukti_pembayaran') is-invalid @enderror"
                                            value="{{old('bukti_pembayaran')}}" required autocomplete="bukti_pembayaran
                                    " placeholder="Enter Durasi Pertandingan" autofocus>
                                        <div class="invalid-feedback">
                                            Mohon periksa kembali ukuran dan format file Bukti Pembayaran! <br>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <p class="mt-1" style="color: red; font-style:italic; font-size: 13px;">* Bukti
                                            Pembayaran harus berformat JPG, JPEG, PNG! Max-size:500kb</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <button type="submit" class="btn btn-primary" style=" border-radius:15px;"
                                            onclick="return confirm('Apakah anda yakin data yang di isi sudah benar?')">Send
                                            Request</button>
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow bg-dark mt-5" style=" border-radius:15px;">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">History Pembayaran</div>
        </div>
        <div class="card shadow p-4 mb-5" style=" border-radius:15px;">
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
                            <th class="align-middle text-center">Status Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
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
                            <td class="align-middle text-center">{{$row->status_pembayaran}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- dashboard -->

@endsection

@extends('templates.admin')

@section('title','Data Member')

@section('content')

<!-- dashboard -->
<div class="row">

    <div class="col-sm-12">

    </div>
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark">
            <div class="mt-2 mb-2 ml-4 text-center" style="color: white; font-size:22px;">Data Member</div>
        </div>
        <div class="card shadow p-4">
            <div class="">Time : <p id="clock" class="d-inline"></p>
                <a href="/admin/cetak_datamember" target="blank" class="card-link btn btn-info float-right">Cetak</a>
                <table>
                    <tr>
                        <td>Sort</td>
                        <td>:</td>
                        <td>
                            <select name="keyword" class="form-control" id="select_aktivasi">
                                <option value="Y">Aktif</option>
                                <option value="N">Tidak Aktif</option>
                            </select>
                        </td>
                    </tr>
                </table>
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
            </div>
            <hr>
            <div class="table-responsive" id="boxtable">
                <table class="table" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle  text-center">No</th>
                            <th class="align-middle text-center">User ID</th>
                            <th class="align-middle text-center">Nama</th>
                            <th class="align-middle text-center">Tempat/ Tanggal Lahir</th>
                            <th class="align-middle text-center">Alamat</th>
                            <th class="align-middle text-center">No. Whatsapp</th>
                            <th class="align-middle text-center">@Instagram</th>
                            <th class="align-middle text-center">Email</th>
                            <th class="align-middle text-center">Usermame</th>
                            <th class="align-middle text-center">Password</th>
                            <th class="align-middle text-center">Foto</th>
                            <th class="align-middle text-center">Aktivasi</th>
                            <th class="align-middle text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="datamember">
                        @foreach($member as $row)
                        <tr>
                            <td class="align-middle text-center">1 </td>
                            <td class="align-middle text-center">MBR2021{{str_pad($row->id_users, 3, 0,STR_PAD_LEFT)}}
                            </td>
                            <td class="align-middle text-center">{{$row->name}}</td>
                            <td class="align-middle text-center">
                                {{$row->tempat_lahir}} /
                                {{\Carbon\Carbon::create($row->tanggal_lahir)->format('d F Y')}}
                            </td>
                            <td class="align-middle text-center">{{$row->alamat}}</td>
                            <td class="align-middle text-center">{{$row->no_whatsapp}}</td>
                            <td class="align-middle text-center">{{$row->instagram}}</td>
                            <td class="align-middle text-center">{{$row->email}}</td>
                            <td class="align-middle text-center">{{$row->username}}</td>
                            <td class="align-middle text-center">********</td>
                            <td class="align-middle text-center"><img src="{{Storage::url($row->foto)}}"
                                    class="rounded-circle" style="width: 100px; height:100px;" alt=""></td>
                            <td class="align-middle text-center">
                                @if($row->aktivasi == 'Y')
                                <form action="/admin/aktivasi/data_member/{{$row->id_users}}" method="POST">
                                    @method('patch')
                                    @csrf
                                    <button class="btn btn-success"
                                        onclick="return confirm('Anda yakin ubah aktivasi?')">Y</button>
                                </form>
                                @else
                                <form action="/admin/aktivasi/data_member/{{$row->id_users}}" method="POST">
                                    @method('patch')
                                    @csrf
                                    <button class="btn btn-danger"
                                        onclick="return confirm('Anda yakin ubah aktivasi?')">N</button>
                                </form>
                                @endif
                            </td>
                            <td class="align-middle">
                                <div class="row">

                                    <a href="/admin/edit_datamember/{{$row->id_users}}" class="btn btn-warning mr-1"
                                        data-toggle="tooltip" data-placement="top" title="Ubah!"><i
                                            class="fas fa-edit"></i></a>
                                    <form action="/admin/datamember/{{$row->id_users}}" class="d-inline" method="post">
                                        @method('delete')
                                        @csrf
                                        <button class="btn btn-danger" type="submit" data-toggle="tooltip"
                                            title="Hapus!" onclick="return (hapus())"><i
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

<script>
    $('.sort').on('click',function(){
        console.log($(this).data(id))

        
    })
</script>

<script src="js/datamember.js"></script>
@endsection

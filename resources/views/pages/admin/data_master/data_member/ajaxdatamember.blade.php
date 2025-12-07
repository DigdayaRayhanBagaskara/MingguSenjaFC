<tbody>
    @foreach($aktivasi as $row)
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
        <td class="align-middle text-center"><img src="{{Storage::url($row->foto)}}" class="rounded-circle"
                style="width: 100px; height:100px;" alt=""></td>
        <td class="align-middle text-center">
            @if($row->aktivasi == 'Y')
            <form action="/admin/aktivasi/data_member/{{$row->id_users}}" method="POST">
                @method('patch')
                @csrf
                <button class="btn btn-success" onclick="return confirm('Anda yakin ubah aktivasi?')">Y</button>
            </form>
            @else
            <form action="/admin/aktivasi/data_member/{{$row->id_users}}" method="POST">
                @method('patch')
                @csrf
                <button class="btn btn-danger" onclick="return confirm('Anda yakin ubah aktivasi?')">N</button>
            </form>
            @endif
        </td>
        <td class="align-middle">
            <div class="row">

                <a href="/admin/edit_datamember/{{$row->id_users}}" class="btn btn-warning mr-1" data-toggle="tooltip"
                    data-placement="top" title="Ubah!"><i class="fas fa-edit"></i></a>
                <form action="/admin/datamember/{{$row->id_users}}" class="d-inline" method="post">
                    @method('delete')
                    @csrf
                    <button class="btn btn-danger" type="submit" data-toggle="tooltip" title="Hapus!"
                        onclick="return (hapus())"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </td>
    </tr>
    @endforeach
</tbody>

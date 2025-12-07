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
        <td class="align-middle text-center"><img src="{{Storage::url($row->bukti_pembayaran)}}" style="width: 70px;"
                alt=""></td>
        <td class="align-middle text-center">{{$row->silver}}</td>
        <td class="align-middle text-center">{{$row->gold}}</td>
        <td class="align-middle text-center">
            <div class="row">
                <form action="/admin/partisipasi_member/{{$row->id_partisipasi}}"
                    onclick="return confirm('Apakah anda yakin pembayaran ini akan dikonfirmasi?')" method="post"
                    enctype="multipart/form-data">
                    @method('patch')
                    @csrf
                    <input type="hidden" name="id_partisipasi" value="{{$row->id_partisipasi}}">
                    <input type="hidden" name="username" value="{{$row->username}}">
                    <input type="hidden" name="ya" value="ya">
                    @if($row->status_pembayaran == 'diproses')
                    <button type="submit" class="btn btn-success">Ya</button>
                </form>
                <form action="/admin/partisipasi_member/{{$row->id_partisipasi}}"
                    onclick="return confirm('Apakah anda yakin pembayaran ini tidak dikonfirmasi?')" method="post">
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

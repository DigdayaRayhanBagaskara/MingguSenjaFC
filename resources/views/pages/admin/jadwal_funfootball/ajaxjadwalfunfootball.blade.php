<tbody>
        @foreach($jadwalFunFootball as $row)
        <tr>
            <td class="align-middle text-center">{{$loop->iteration}}</td>
            <td class="align-middle text-center"><a href="/admin/team_posisi/{{$row->id_team_posisi}}"
                    style="text-decoration: none;color:black;">MSFC{{str_pad($row->id_pertandingan, 2, 0, STR_PAD_LEFT)}}{{\Carbon\Carbon::create($row->tanggal)->format('dmY')}}</a>
            </td>
            <td class="align-middle v">{{\Carbon\Carbon::create($row->tanggal)->format('d/m/Y')}}</td>
            <td class="align-middle text-center">{{$row->waktu}}</td>
            <td class="align-middle text-center">{{$row->nama_lapangan}}</td>
            <td class="align-middle text-center">{{$row->nama_team_1}}</td>
            <td class="align-middle text-center">{{$row->nama_team_2}}</td>
            <td class="align-middle text-center">{{$row->durasi_pertandingan}}menit</td>
            <td class="align-middle text-center">{{$row->nama_wasit}}</td>
            <td class="align-middle text-center">{{$row->waktu_babak1}}</td>
            <td class="align-middle text-center">{{$row->status_babak1}}</td>
            <td class="align-middle text-center">
                @if($row->status_babak1 == 'belum')
                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                    @method('patch')
                    @csrf
                    <input type="hidden" name="kick_off1" value="{{$row->status_babak1}}">
                    <input type="hidden" name="start" value="start">
                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                    <button class="btn btn-primary mr-1">Start</button>
                </form>
                @elseif($row->status_babak1 == 'sedang')
                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                    @method('patch')
                    @csrf
                    <input type="hidden" name="kick_off1" value="{{$row->status_babak1}}">
                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                    <input type="hidden" name="cancel" value="cancel">
                    <button class="btn btn-warning">Cancel</button>
                </form>
                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                    @method('patch')
                    @csrf
                    <input type="hidden" name="kick_off1" value="{{$row->status_babak1}}">
                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                    <input type="hidden" name="end" value="end">
                    <button class="btn btn-danger">Akhiri</button>
                </form>
                @elseif('sudah')
                <div class="bg-success text-light">Selesai</div>
                @endif
            </td>
            <td class="align-middle text-center">{{$row->waktu_babak2}}</td>
            <td class="align-middle text-center">{{$row->status_babak2}}</td>
            <td class="align-middle text-center">
                @if($row->status_babak2 == 'belum')
                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                    @method('patch')
                    @csrf
                    <input type="hidden" name="kick_off2" value="{{$row->status_babak2}}">
                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                    <input type="hidden" name="status_babak1" value="{{$row->status_babak1}}">
                    <input type="hidden" name="start" value="start">
                    <button class="btn btn-primary mr-1">Start</button>
                </form>
                @elseif($row->status_babak2 == 'sedang')
                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                    @method('patch')
                    @csrf
                    <input type="hidden" name="kick_off2" value="{{$row->status_babak2}}">
                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                    <input type="hidden" name="status_babak1" value="{{$row->status_babak1}}">
                    <input type="hidden" name="cancel" value="cancel">
                    <button class="btn btn-warning">Cancel</button>
                </form>
                <form action="/admin/kick_off/{{$row->id_pertandingan}}" method="POST">
                    @method('patch')
                    @csrf
                    <input type="hidden" name="kick_off2" value="{{$row->status_babak2}}">
                    <input type="hidden" name="id_pertandingan" value="{{$row->id_pertandingan}}">
                    <input type="hidden" name="status_babak1" value="{{$row->status_babak1}}">
                    <input type="hidden" name="end" value="end">
                    <button class="btn btn-danger">Akhiri</button>
                </form>
                @elseif('sudah')
                <div class="bg-success text-light">Selesai</div>
                @endif
            </td>
            <td class="align-middle text-center">
                @if($row->status_pertandingan == 'belum')
                Belum Berlangsung
                @elseif($row->status_pertandingan == 'sedang')
                Sedang Berlangsung
                @elseif($row->status_pertandingan == 'sudah')
                Sudah Berlangsung
                @endif
            </td>
            <td class="align-middle text-center">
                @if($row->status_pertandingan == 'belum' &&
                    $row->posisi->team1_p001 == 'null' &&
                    $row->posisi->team1_p002 == 'null' &&
                    $row->posisi->team1_p003 == 'null' &&
                    $row->posisi->team1_p004 == 'null' &&
                    $row->posisi->team1_p005 == 'null' &&
                    $row->posisi->team1_p006 == 'null' &&
                    $row->posisi->team1_p007 == 'null' &&
                    $row->posisi->team1_p008 == 'null' &&
                    $row->posisi->team1_p009 == 'null' &&
                    $row->posisi->team1_p010 == 'null' &&
                    $row->posisi->team1_p011 == 'null' &&
                    $row->posisi->team2_p001 == 'null' &&
                    $row->posisi->team2_p002 == 'null' &&
                    $row->posisi->team2_p003 == 'null' &&
                    $row->posisi->team2_p004 == 'null' &&
                    $row->posisi->team2_p005 == 'null' &&
                    $row->posisi->team2_p006 == 'null' &&
                    $row->posisi->team2_p007 == 'null' &&
                    $row->posisi->team2_p008 == 'null' &&
                    $row->posisi->team2_p009 == 'null' &&
                    $row->posisi->team2_p010 == 'null' &&
                    $row->posisi->team2_p011 == 'null' )
                <div class="row">
                    <a href="/admin/edit_jadwalfunfootball/{{$row->id_pertandingan}}"
                        class="btn btn-warning mr-1" data-toggle="tooltip" data-placement="top"
                        title="Ubah!"><i class="fas fa-edit"></i></a>
                    <form action="/admin/jadwalfunfootball/{{$row->id_pertandingan}}" class="d-inline"
                        method="post"
                        onclick="return confirm('Apakah anda ingin menghapus jadwal pertandingan ini?!')">
                        @method('delete')
                        @csrf
                        <button class="btn btn-danger" data-toggle="tooltip" title="Hapus!"><i
                                class="fas fa-trash"></i></button>
                    </form>
                </div>
                @else
                Lock
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
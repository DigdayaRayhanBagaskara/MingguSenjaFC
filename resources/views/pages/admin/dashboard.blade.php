@extends('templates.admin')

@section('title','Dashboard')

@section('content')

@if($jumlah == null)
<!-- dashboard -->
<div class="row">
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark text-center" style="border-radius: 15px;">
            <div class="mt-2 mb-2 ml-4 " style="color: white; font-size:22px;">Dashboard</div>
        </div>
        <div class="card shadow p-4 mb-3" style="border-radius: 15px;">
            <div class="justify-content-center d-flex">
                <div class="row mb-2" style="margin-right:740px;">
                    <table>
                        <tr>
                            <td style="font-size: 20px; color:black;">Jadwal Pertandingan</td>
                            <td>:</td>
                            <td>
                                <form action="">
                                    @csrf
                                    <select name="keyword" class="form-control" id="">
                                    </select>
                                </form>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="justify-content-center d-flex row">
                <table class="" style="margin-right:390px;">
                    <tr>
                        <td>Wasit</td>
                        <td>:</td>
                        <td> </td>
                    </tr>
                    <tr>
                        <td>Lapangan</td>
                        <td>:</td>
                        <td> </td>
                    </tr>
                </table>
                <table class="" style="margin-right:370px;">
                    <tr>
                        <td>Status Pertandingan</td>
                        <td>:</td>
                        <td> </td>
                    </tr>
                    <tr>
                        <td>Babak</td>
                        <td>:</td>
                        <td> </td>
                    </tr>
                </table>
            </div>
            <div class="justify-content-center d-flex">
                <div class="">

                    <img src="../../backend/img/lapangan1.jpg" style="width: 1040px;  border-radius:30px" alt="">

                    <div class=""> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p1GK1"
                            style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p2BTkiri1"
                            style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p3BTkanan1" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p4BSkiri1"
                            style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p5BSkanan1" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p6GLtengah1" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p7GLkiri1"
                            style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p8GLkanan1" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p9Ptengah1" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p10Pkiri1"
                            style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p11Pkanan1" style="text-decoration: none; color:black;"></i> 
                    </div>
                    <div class=""> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p1GK21"
                            style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p2BTkiri21" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p3BTkanan21" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p4BSkiri21" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p5BSkanan21" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p6GLtengah21" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p7GLkiri21" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p8GLkanan21" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p9Ptengah21" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p10Pkiri21" style="text-decoration: none; color:black;"></i> 
                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p11Pkanan21" style="text-decoration: none; color:black;"></i> 
                    </div>

                    <div class="row text-center">
                        <div class="textgol1"><b> Scorer : </b>
                            <br>
                        </div>
                        <div class="textscore1 ml-3"><br><br> <b>Score : <br>
                                VS
                                <br>
                                :
                            </b>
                        </div>
                        <div class="textgol11 ml-3 text-center"><b> Scorer :</b>
                            <br>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

</div>
<!-- dashboard -->


@else
<!-- dashboard -->
<div class="row">
    <div class="col-sm-12 justify-content-center">
        <div class="card shadow bg-dark text-center" style="border-radius: 15px;">
            <div class="mt-2 mb-2 ml-4 " style="color: white; font-size:22px;">Dashboard</div>
        </div>
        <div class="card shadow p-4 mb-3" style="border-radius: 15px;" id="datadashboardadmin">
            <div class="justify-content-center d-flex">
                <div class="row mb-2" style="margin-right:510px;">
                    <table>
                        <tr>
                            <td style="font-size: 20px; color:black;">Jadwal Pertandingan</td>
                            <td>:</td>
                            <td>
                                <form action="">
                                    @csrf
                                    <select name="keyword" class="form-control" id="date_admin">
                                        @foreach($jadwal as $row)
                                        <option value="{{$row->id_pertandingan}}">{{\Carbon\Carbon::create($row->tanggal)->format('D')}},
                                                {{\Carbon\Carbon::create($row->tanggal)->format('d F Y')}} | Pukul
                                                {{$row->waktu}}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="justify-content-center d-flex row">
                <table class="" style="margin-right:250px;">
                    <tr>
                        <td>Wasit</td>
                        <td>:</td>
                        <td>{{$jadwalFunFootball->nama_wasit}}</td>
                    </tr>
                    <tr>
                        <td>Lapangan</td>
                        <td>:</td>
                        <td>{{$jadwalFunFootball->nama_lapangan}}</td>
                    </tr>
                </table>
                <table class="" style="margin-right:200px;">
                    <tr>
                        <td>Status Pertandingan</td>
                        <td>:</td>
                        <td>{{$jadwalFunFootball->status_babak1}} berlangsung</td>
                    </tr>
                    <tr>
                        <td>Babak</td>
                        <td>:</td>
                        <td>
                            @if($jadwalFunFootball->status_babak2 == 'sedang')
                            Babak II {{$jadwalFunFootball->nama_team_1}} VS {{$jadwalFunFootball->nama_team_2}}
                            @else
                            Babak I {{$jadwalFunFootball->nama_team_1}} VS {{$jadwalFunFootball->nama_team_2}}
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            <div class="justify-content-center d-flex">
                <div class="">

                    <img src="../../backend/img/lapangan1.jpg" style="width: 1040px;  border-radius:30px" alt="">

                    <div class="">
                        @if($jadwalFunFootball->posisi->team1_p001 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p1GK1"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team1_p001}}"
                            class="fas fa-user p1GK1" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team1_p002 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p2BTkiri1"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team1_p002}}"
                            class="fas fa-user p2BTkiri1" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team1_p003 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p3BTkanan1" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team1_p003}}"
                            class="fas fa-user p3BTkanan1" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team1_p004 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p4BSkiri1"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team1_p004}}"
                            class="fas fa-user p4BSkiri1" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team1_p005 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p5BSkanan1" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team1_p005}}"
                            class="fas fa-user p5BSkanan1" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team1_p006 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p6GLtengah1" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team1_p006}}"
                            class="fas fa-user p6GLtengah1" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team1_p007 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p7GLkiri1"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team1_p007}}"
                            class="fas fa-user p7GLkiri1" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team1_p008 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p8GLkanan1" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team1_p008}}"
                            class="fas fa-user p8GLkanan1" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team1_p009 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p9Ptengah1" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team1_p009}}"
                            class="fas fa-user p9Ptengah1" style="text-decoration: none; color:black;"></i>
                        @endif
                        @if($jadwalFunFootball->posisi->team1_p010 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p10Pkiri1"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team1_p010}}"
                            class="fas fa-user p10Pkiri1" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team1_p011 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p11Pkanan1" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team1_p011}}"
                            class="fas fa-user p11Pkanan1" style="text-decoration: none; color:black;"></i>
                        @endif
                    </div>
                    <div class="">
                        @if($jadwalFunFootball->posisi->team2_p001 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!" class="far fa-user p1GK21"
                            style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team2_p001}}"
                            class="fas fa-user p1GK21" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team2_p002 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p2BTkiri21" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team2_p002}}"
                            class="fas fa-user p2BTkiri21" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team2_p003 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p3BTkanan21" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team2_p003}}"
                            class="fas fa-user p3BTkanan21" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team2_p004 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p4BSkiri21" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team2_p004}}"
                            class="fas fa-user p4BSkiri21" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team2_p005 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p5BSkanan21" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team2_p005}}"
                            class="fas fa-user p5BSkanan21" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team2_p006 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p6GLtengah21" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team2_p006}}"
                            class="fas fa-user p6GLtengah21" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team2_p007 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p7GLkiri21" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team2_p007}}"
                            class="fas fa-user p7GLkiri21" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team2_p008 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p8GLkanan21" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team2_p008}}"
                            class="fas fa-user p8GLkanan21" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team2_p009 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p9Ptengah21" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team2_p009}}"
                            class="fas fa-user p9Ptengah21" style="text-decoration: none; color:black;"></i>
                        @endif
                        @if($jadwalFunFootball->posisi->team2_p010 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p10Pkiri21" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team2_p010}}"
                            class="fas fa-user p10Pkiri21" style="text-decoration: none; color:black;"></i>
                        @endif

                        @if($jadwalFunFootball->posisi->team2_p011 == null)

                        <i data-toggle="tooltip" data-placement="top" title="Slot kosong!"
                            class="far fa-user p11Pkanan21" style="text-decoration: none; color:black;"></i>
                        @else
                        <i data-toggle="tooltip" data-placement="top" title="{{$jadwalFunFootball->posisi->team2_p011}}"
                            class="fas fa-user p11Pkanan21" style="text-decoration: none; color:black;"></i>
                        @endif
                    </div>

                    <div class="row text-center">
                        <div class="textgol1"><b> Scorer : </b>
                            <br>
                            @foreach($scorer1 as $row)
                            {{$row->username}}'{{$row->menit}} <br>
                            @endforeach
                        </div>
                        <div class="textscore1 ml-3"><br><br> <b>Score : <br>
                                {{$jadwalFunFootball->nama_team_1}} VS
                                {{$jadwalFunFootball->nama_team_2}} <br>
                                {{$total_score1}} : {{$total_score2}}
                            </b>
                        </div>
                        <div class="textgol11 ml-3 text-center"><b> Scorer :</b>
                            <br>
                            @foreach($scorer2 as $row)
                            {{$row->username}}'{{$row->menit}} <br>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

</div>
<!-- dashboard -->
@endif
<script src="js/dashboardadmin.js"></script>
@endsection

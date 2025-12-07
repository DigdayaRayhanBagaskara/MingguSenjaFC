@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card" style="border-radius: 25px; margin-bottom:20px; margin-top: 20px;">
                <div class="card-header text-center">{{ __('Member') }}</div>

                <div class="card-body">
                    <div class="card shadow p-4 bg-warning">Maaf akun anda belum diaktivasi oleh admin! <br> Silahkan
                        tunggu 1 hari atau hubungi admin pada menu contact person!</div>
                    <table class=" table">
                        <tr>
                            <td>Nama Lengkap</td>
                            <td>: &nbsp;</td>
                            <td colspan="2">{{Auth::user()->name}}</td>
                        </tr>
                        <tr>
                            <td>Tempat/Tanggal Lahir</td>
                            <td>: &nbsp;</td>
                            <td colspan="2">{{Auth::user()->tempat_lahir}} / {{Auth::user()->tanggal_lahir}}</td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td>: &nbsp;</td>
                            <td colspan="2">{{Auth::user()->alamat}} </td>
                        </tr>
                        <tr>
                            <td>No. Whatsapp</td>
                            <td>: &nbsp;</td>
                            <td colspan="2">{{Auth::user()->no_whatsapp}}</td>
                        </tr>
                        <tr>
                            <td>@Instagram</td>
                            <td>: &nbsp;</td>
                            <td colspan="2">{{Auth::user()->instagram}}</td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>: &nbsp;</td>
                            <td colspan="2">{{Auth::user()->email}}</td>
                        </tr>
                        <tr>
                            <td>Username</td>
                            <td>: &nbsp;</td>
                            <td colspan="2"> &nbsp;{{Auth::user()->username}}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

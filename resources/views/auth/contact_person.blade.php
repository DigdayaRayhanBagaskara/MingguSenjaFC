@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card" style="border-radius: 25px; margin-bottom:170px; margin-top: 110px;">
                <div class="card-header text-center">{{ __('Contact Person') }}</div>

                <div class="card-body" style="margin-left: 150px;">
                <i class="fab fa-whatsapp" style="font-size: 20px;" aria-hidden="true"> Whatsapp Admin</i><a href="" class="d-inline" style="text-decoration: none; font-size: 20px;"> : +6283148851255</a><br>
                <i class="fab fa-whatsapp" style="font-size: 20px;" aria-hidden="true"> Email</i><a href="" class="d-inline" style="text-decoration: none; font-size: 20px;"> : Official_MSFC@gmail.com</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

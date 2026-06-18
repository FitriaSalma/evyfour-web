@extends('layouts.main')

@section('container')
<div class="col-md-12">
    <h1 class="mb-3">Service Type</h1>
    <div class="mb-3">
        @foreach ($types as $type)
        <div class="card mb-3">
            <div class="row flex-row-reverse mx-2">
                <div class="col-sm-3 text-center">
                    <i class="bi-{{ $type->logo }}" style="font-size: 5rem;"></i>
                </div>
                <div class="col-sm-9 card-body">
                    <h4 class="card-title">{{ $type->name }}</h4>
                    <p class="card-text">{{ $type->description }}</p>
                    <a href="/service/{{ $type->slug }}" class="btn btn-warning">See More</a>
                </div>
            </div>
        </div>
    @endforeach
    <div class="card mb-3">
        <div class="row flex-row-reverse mx-2">
            <div class="col-sm-3 text-center">
                <i class="bi-gear" style="font-size: 5rem;"></i>
            </div>
            <div class="col-sm-9 card-body">
                <h4 class="card-title">{{ $otherType->name }}</h4>
                <p class="card-text">{{ $otherType->description }}</p>
                <a href="/order-form/{{ $otherType->slug }}" class="btn btn-warning">Order Custom</a>
            </div>
        </div>
    </div>
    </div>
    <hr>
    <div class="mb-4">
        <h1>Sponsorship</h1>
        <p>Jika produk panjenengan ingin ditaruh di setiap video evyfour silakan kontak ke nomor {{ $show->phone }} atau klik tombol dibawah ini:</p>
        <a href="/service/sponsorship" class="btn btn-warning ms-2">See More</a>
        <a href="https://wa.me/6285895306839" class="btn btn-success ms-2">WhatsApp</a>
    </div>
    <hr>
</div>
@endsection

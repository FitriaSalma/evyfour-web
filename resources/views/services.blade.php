@extends('layouts.main')

@section('container')
<div class="col-md-12">
    <h5><a href="/service">{{ $title }}</a> > {{ $type->name }}</h5>
    <h1 class="mb-3">Service List</h1>

    @foreach ($services as $service)
        <div class="mb-3">
            <h4>{{ $loop->iteration }}. {{ $service->name }}</h4>
            <p class="mb-1">{{ $service->description }}</p>
            @if ($service->price_min != 0)
                <p class="mb-2">Price range: @currency($service->price_min)
                @if ($service->price_max != 0)
                    - @currency($service->price_max)
                @endif
            @endif
            </p>
            <a href="/order-form/service/{{ $service->id }}" class="btn btn-warning">Order</a>
        </div>
    @endforeach
    <hr>
    <div class="mb-4">
        <p>Jika tertarik atau sekedar ingin tanya-tanya silakan kontak ke nomor {{ $show->phone }} atau klik tombol dibawah ini:</p>
        <a href="https://wa.me/{{ $show->whatsapp }}" class="btn btn-success ms-2">WhatsApp</a>
        <a href="mailto:{{ $show->email }}" class="btn btn-danger ms-2">Email</a>
    </div>
    <hr>
</div>
@endsection


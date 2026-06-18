@extends('layouts.main')

@section('container')
<div class="col-md-12">
    {{-- <h5>{{ $title }}</h5> --}}
    <h1>Review</h1>
    <h5>Nama Pemesan: {{ $order->name }}</h5>
    <h6>Nama Layanan: {{ $order->service->name }}</h6>
    <h6>Jenis Layanan: {{ $order->type->name }}</h6>
    <form action="/review-form" method="POST" class="mb-5">
        @csrf
    {{-- <table> --}}

        <input type="hidden" name="order_id" value="{{ $order->id }}">
        <input type="hidden" name="service_id" value="{{ $order->service->id }}">
        <input type="hidden" name="type_id" value="{{ $order->type->id }}">

        <div class="mb-3"> 
            <label for="gender" class="form-label @error('rating') is-invalid @enderror">Rating: </label><br>
            <input type="radio" id="1" name="rating" value="1">
            <label for="1">1</label>
            <input type="radio" id="2" name="rating" value="2">
            <label for="2">2</label>
            <input type="radio" id="3" name="rating" value="3">
            <label for="3">3</label>
            <input type="radio" id="4" name="rating" value="4">
            <label for="4">4</label>
            <input type="radio" id="5" name="rating" value="5">
            <label for="5">5</label>
        </div>
        {{-- <div class="input-group mb-3">
            <input type="text" class="form-control @error('message') is-invalid @enderror" name="message" placeholder="Ulasan" value="{{ old('name') }}">

        </div> --}}

        <div class="input-group my-3">
            <textarea name="message" class="form-control @error('message') is-invalid @enderror" cols="30" rows="7" placeholder="Ulasan anda">{{ old('message') }}</textarea>
        </div>
        <a href="/qna" class="btn btn-secondary ms-2">Cancel</a>
        <button type="submit" class="btn btn-primary ms-2">Submit</button>
    {{-- </table> --}}
    </form>
    <hr>
</div>
@endsection

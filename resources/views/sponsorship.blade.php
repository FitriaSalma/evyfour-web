@extends('layouts.main')

@section('container')
<div class="col-md-12">
    <div class="mb-4">
        <h1>Sponsorship</h1>
        <p class="mb-3"><a href="/service">< Back to Service</a></p>
        <p style="text-align: justify;">{{ $show->sponsorship }}</p>
        <a href="/sponsor-form" class="btn btn-warning ms-2">Join Sponsorship</a>
    </div>
    <hr>
    <div class="mb-4">
        <p>Jika tertarik atau sekedar ingin tanya-tanya silakan kontak ke nomor {{ $show->phone }} atau klik tombol dibawah ini:</p>
        <a href="https://wa.me/{{ $show->whatsapp }}" class="btn btn-success ms-2">WhatsApp</a>
        <a href="mailto:{{ $show->email }}" class="btn btn-danger ms-2">Email</a>
    </div>
    <hr>
    {{-- <h1>Review</h1>
    @if ($reviews->count())
    @else
        <p class="text-center fs-4">No review yet.</p>
    @endif
    <hr> --}}
</div>
@endsection

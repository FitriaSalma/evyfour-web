@extends('layouts.main')

@section('container')
    {{-- @if (session()->has('success'))
    <div class="alert alert-success col-lg-8" role="alert">
      {{ session('success') }}
    </div>
    @endif --}}
    <h5>Pemesanan Berhasil</h5>
    <h2>Terimakasih {{ session('name') }}</h2>
    <div class="mb-4">
        <p>Kami akan menghubungi anda secepatnya untuk penindakan selanjutnya. Anda juga dapat menghubungi kami ke nomor {{ $show->phone }} atau klik tombol dibawah ini:</p>
        <a href="https://wa.me/{{ $show->whatsapp }}" class="btn btn-success ms-2">WhatsApp</a>
        <a href="mailto:{{ $show->email }}" class="btn btn-danger ms-2">Email</a>
    </div>
    <hr>
    <a href="/" class="btn btn-warning ms-2 my-3"><i class="bi bi-arrow-left me-1"></i>Back to Home</a>
    <hr>
@endsection

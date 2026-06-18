@extends('layouts.main')

@section('container')
<div class="col-md-12">
    {{-- @if (session()->has('success'))
        <div class="alert alert-success col-lg-8" role="alert">
        {{ session('success') }}
        </div>
    @endif --}}
    <h1 class="mb-2">About Us</h1>
    <div class="mb-3">
        <p class="text-justify" style="text-align: justify;">{{ $show->body }}</p>
    </div>
    <div class="mb-4">
        <p>Jika tertarik atau sekedar ingin tanya-tanya silakan kontak ke nomor {{ $show->phone }} atau klik tombol dibawah ini:</p>
        <a href="https://wa.me/{{ $show->whatsapp }}" class="btn btn-success ms-2">WhatsApp</a>
        <a href="mailto:{{ $show->email }}" class="btn btn-danger ms-2">Email</a>
    </div>
    {{-- <a href="https://goo.gl/maps/Ta43TE955NdSJhtn6" terget="_blank">map</a>
    <a href="https://wa.me/qr/543TZ3O4JHQ3C1" terget="_blank">no hp</a> --}}
    <hr>
    <h1 class="mb-3">Our Team</h1>
    <div class="row g-0">
        @foreach ($teams as $team)
            <div class="col-6 col-sm-4 col-md-3 col-lg-2 text-center">
                <button class="btn rounded-circle bg-warning mb-1" style="height: 70px; width: 70px;">
                    <i class="bi bi-person-fill" style="font-size: 2rem;"></i>
                </button>
                <h5 class="mb-0">{{ $team->name }}</h5>
                <p class="mt-0">{{ $team->section }}</p>
            </div>
        @endforeach
    </div>
    <hr>
    <h1 class="mb-3">Form Comment</h1>
    @if(session()->has('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif
    <form action="/comment" method="POST">
        @csrf
        <fieldset>
            <div class="row">
                <div class="mb-3 col-md-6">
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Name" value="{{ old('name') }}">
                </div>
                <div class="mb-3 col-md-6">
                    <input type="text" class="form-control @error('contact') is-invalid @enderror" name="phone" placeholder="Phone Number" value="{{ old('phone') }}">
                </div>
            </div>
            <div class="mb-3">
                <textarea name="message" class="form-control @error('message') is-invalid @enderror" cols="30" rows="10" placeholder="Message">{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary ms-2">Submit</button>
        </fieldset>
    </form>
    
    @if ($comments->count())
    <hr>
    <h1 class="mb-3" id="comment">Comments</h1>
        @foreach ($comments as $comment)
            <ul class="nav flex">
                
                <li class="me-3">
                    <a href="#" style="color: white">
                        <button class="btn rounded-circle bg-dark bi bi-person-fill" style="color: white"></button>
                        {{-- {{ $social->name }} --}}
                    </a>
                {{-- <i class=" rounded-circle btn-primary"> --}}
                </i>
                <li>
                    <small class="text-muted"><ul class="nav flex">
                        <li>{{ $comment->name }}</li>
                        <li class="mx-1"> | </li>
                        <li>{{ $comment->created_at->diffForHumans() }}</li>
                    </ul></small>
                    <p>"{{ $comment->message }}"</p>
                </li>
            </ul>
        @endforeach
    @else
        <p class="text-center fs-4">No comment yet.</p>
    @endif
    <hr>
</div>
@endsection
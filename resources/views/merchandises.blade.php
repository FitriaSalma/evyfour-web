@extends('layouts.main')

@section('container')
    <h1>Merchandise</h1>
    <div class="row">
    @foreach ($merchandises as $merchandise)
    <a href="/merchandise/{{ $merchandise->slug }}" class="btn col-sm-4">
      <div class="card">
        <img src="/img/Screenshot.jpg" class="card-img-top" alt="{{ $merchandise->name }}">
        <div class="card-body">
          <h5 class="card-title">{{ $merchandise->name }}</h5>
          <div class="text-end"><p>Rp. {{ $merchandise->price }}</p></div>
        </div>
      </div>
    </a>
    @endforeach
    </div>
    <hr>
@endsection


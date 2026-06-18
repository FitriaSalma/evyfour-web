@extends('layouts.main')

@section('container')
    <h5>{{ $title }} > {{ $merchandise->name }}</h5>
    <div class="card mb-3">
        <div class="row g-0">
          <div class="col-md-4 merch-rev">
            <img src="/img/Screenshot.jpg" class="img-fluid rounded-start" alt="...">
          </div>
          <div class="col-md-8">
            <div class="card-body">
                <h1 class="card-title">{{ $merchandise->name }}</h1>
                <h5 class="card-title">Rp. {{ $merchandise->price }}</h5>
                <div class="text-center">
                <a href="" class="btn btn-warning mt-4">Order Now</a>
                </div>
            </div>
          </div>
        </div>
      </div>
    <article>
        <h5>Description</h5>
        <p>{{ $merchandise->description }}</p>
    </article>
    <a href="\merchandise">Back</a>
    <hr>
    <h2 class="text-center">OTHER MERCHANDISE</h2>
    <div class="row">
        @foreach ($merchandises as $merchandise)
            <a href="/merchandise/{{ $merchandise->slug }}" class="btn col-sm-4">
                <div class="card">
                <img src="/img/Screenshot.jpg" class="card-img-top" alt="...">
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
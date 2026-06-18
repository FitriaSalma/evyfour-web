@extends('layouts.main')


@section('container')
  <div class="container home-content">
    <div id="our-works" class="my-3">
    <h2 class="text-center mb-3"><a href="/portfolio">OUR WORKS</a></h2>
    <div class="row">
      @foreach ($works as $work)
          <div class="col-md-4">
            @if ($work->link == null)
            <img src="/{{ $work->image }}" alt="{{ $work->name }}" class="img-fluid rounded">
            @else
            <iframe controls width="100%" height="200" src="https://www.youtube.com/embed/{{ $work->link }}" frameborder="0"></iframe>
            @endif
            <small class="text-center">{{ $work->name }}</small>
          </div>
      @endforeach
    </div>
      <hr>
    </div>

  <div class="row my-3">
    <div id="article" class="col-md-8">
    <h2 class="text-center mb-3"><a href="/article">ARTICLE</a></h2>
    @foreach ($articles as $article)
      <div class="card mb-3">
        <div class="row g-0">
          <div class="col-md-4">
            @if ($article->thumbnail != 'img/girpasang.jpg')
            <img src="{{ asset('storage/'.$article->thumbnail) }}" alt="{{ $article->title }}" class="img-fluid rounded-start card-img-left">
            @else
            <img src="/{{ $article->thumbnail }}" alt="{{ $article->title }}" class="img-fluid rounded-start card-img-left">
            @endif
          </div>
          <div class="col-md-8">
            <div class="card-body">
              <a href="/article/{{ $article->slug }}">
              <h5 class="card-title">{{ $article->title }}</h5></a>
              <p><a href="/article?category={{ $article->category->slug }}">{{ $article->category->name }}</a></p>
              <p class="card-text">{{ $article->excerpt }}</p>
              <p class="card-text"><small class="text-muted">{{ $article->created_at->diffForHumans() }}</small></p>
            </div>
          </div>
        </div>
      </div>
      <div>
      </div>
    @endforeach
    <div class="d-flex">
      <p class="ms-auto"><a href="/article">see more articles..</a></p>
    </div>
    <hr>
    </div>
    <div id="side" class="col-md-4">
      <div id="video" class="mb-4">
        <h2 class="text-center mb-3">VIDEO</h2>
        @foreach ($varticles as $varticle)
          @if ($varticle->video != null)
          <div class="m-2 rounded"> 
            <iframe controls width="100%" height="200" src="https://www.youtube.com/embed/{{ $varticle->video }}" frameborder="0"></iframe>
          </div>
          @endif
        @endforeach
        <hr>
      </div>
      <div id="category">
        <h2 class="text-center mb-3">CATEGORY LIST</h2>
        @foreach ($categories as $category)
        <h5><a href="/article?category={{ $category->slug }}">{{ $category->name }}</a></h5>
        @endforeach
      </div>
    </div>  
    <hr>
  </div>

    {{-- <h2 class="text-center">MERCHANDISE</h2>
    <div class="row">
        @foreach ($merchandises as $merchandise)
            <a href="/merchandise/{{ $merchandise->slug }}" class="btn col-md-4">
                <div class="card">
                <img src="https://source.unsplash.com/500x600/web-programming" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">{{ $merchandise->name }}</h5>
                    <div class="text-end"><p>Rp. {{ $merchandise->price }}</p></div>
                </div>
                </div>
            </a>
        @endforeach
    </div>
    <hr> --}}
  </div>
@endsection


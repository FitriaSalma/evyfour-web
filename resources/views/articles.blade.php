@extends('layouts.main')

@section('container')
<div class="col-md-12">

    <div class="row mb-4">
      <div class="col-md-5">
        <h1>{{ $title }}</h1>
        @if (request('category'))
          <h4>{{ $category }}</h4>
        @endif
        {{-- @if ($categor)
            <h4>{{ $categor }}</h4>
        @endif --}}
      </div>
      <div class="col-md-7 mt-2">
        <form action="/article">
          @if (request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
          @endif
          <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="Search.." name="search" value="{{ request('search') }}">
            <button class="btn btn-warning" type="submit">cari</button>
          </div>
        </form>
      </div>
    </div>

    @if ($articles->count())

    @foreach ($articles as $article)
      <div class="card mb-3">
        <div class="row">
          <div class="col-md-4">
            @if ($article->thumbnail != 'img/girpasang.jpg')
            <img src="{{ asset('storage/'.$article->thumbnail) }}" alt="{{ $article->title }}" class="img-fluid rounded-start card-img-left">
            @else
            <img src="/{{ $article->thumbnail }}" alt="{{ $article->title }}" class="img-fluid rounded-start card-img-left">
            @endif
              {{-- <img src="/{{ $article->thumbnail }}" class="img-fluid rounded-start card-img-left" alt="{{ $article->title }}"> --}}
            {{-- @endif --}}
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
    @endforeach
    {{-- @foreach ($articles as $article)
        <article class="mb-5">
            <h2><a href="/article/{{ $article->slug }}">{{ $article->title }}</a></h2>
            <h5>{{ $article->team->name }} | <a href="/article/category/{{ $article->category->slug }}">{{ $article->category->name }}</a></h5>
            <p>{{ $article->excerpt }}</p>
        </article>
    @endforeach --}}
    @else
        <p class="text-center fs-4">No article found.</p>
    @endif
    <div class="d-flex">
      {{ $articles->links() }}
    </div>
  
    <hr>
  </div>
@endsection


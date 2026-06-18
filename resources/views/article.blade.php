@extends('layouts.main')

@section('container')
<div class="col-md-12">
    <h5><a href="/article">{{ $title }}</a> > <a href="/article?category={{ $article->category->slug }}">{{ $article->category->name }}</a></h5>
    <h1>{{ $article->title }}</h1>
    <p>{{ $article->user->name }} <small class="text-muted">| {{ $article->created_at->diffForHumans() }}</small></p>
    {{-- @if ($article->thumbnail) --}}
        <div style="height:300px; overflow:hidden; line-height:320px;" class="mb-3">
            @if ($article->thumbnail != 'img/girpasang.jpg')
            <img src="{{ asset('storage/'.$article->thumbnail) }}" alt="{{ $article->title }}" class="img-fluid pt-3" style="margin: -50% auto;height:auto; ">
            @else
            <img src="/{{ $article->thumbnail }}" alt="{{ $article->title }}" class="img-fluid pt-3" style="margin: -50% auto;height:auto; ">
            @endif
        </div>
    {{-- @else --}}
        {{-- <img src="https://source.unsplash.com/{{ $article->thumbnail }}" alt="{{ $article->title }}">
    @endif --}}
    <article style="text-align: justify;">
        <p class="text-justify">{!! $article->body !!}</p>
    </article>
    <a href="\article">Back to Article List</a>
    <hr>
</div>
@endsection
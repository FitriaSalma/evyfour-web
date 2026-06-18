@extends('admin.layouts.main')

@section('container')
<div class="container mt-4">
    <div class="col-lg-8">
        <h1>{{ $article->title }}</h1>
        <h5>{{ $article->team->name }} | {{ $article->category->name }}</h5>
        @if ($article->thumbnail)
        <div style="max-height:300px; overflow:hidden;">
            <img src="{{ asset('storage/'. $article->thumbnail) }}" alt="{{ $article->title }}" class="img-fluid mt-3">
        </div>
        @else
            <img src="" alt="{{ $article->title }}">
        @endif
        <article>
            <p>{!! $article->body !!}</p>
        </article>
        <a href="/admin/articles" class="btn btn-success"><span data-feather="arrow-left"></span>Back</a>
        <a href="/admin/articles/index" class="btn btn-warning"><span data-feather="edit"></span>Edit</a>
        <hr>
    </div>
</div>
@endsection
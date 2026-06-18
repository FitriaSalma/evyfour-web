@extends('admin.layouts.main')

@section('container')
<div class="container mt-4">
    <div class="col-lg-8 mb-5">
        <h1>{{ $article->title }}</h1>
        <h5>
            @can('admin')
            {{ $article->user->name }} | 
            @endcan
            {{ $article->category->name }}</h5>
            <p><small class="text-muted">{{ $article->created_at->diffForHumans() }}</small></p>
            
        {{-- @if ($article->thumbnail) --}}
        <div style="max-height:300px; overflow:hidden; line-height:300px;">
            @if ($article->thumbnail != 'img/girpasang.jpg')
            <img src="{{ asset('storage/'.$article->thumbnail) }}" alt="{{ $article->title }}" class="img-fluid pt-3" style="margin: -50% auto;height:auto; ">
            @else
            <img src="/{{ $article->thumbnail }}" alt="{{ $article->title }}" class="img-fluid pt-3" style="margin: -50% auto;height:auto; ">
            @endif
        </div>
        {{-- @else
            <img src="" alt="{{ $article->title }}">
        @endif --}}
        <article style="text-align: justify;">
            <p>{!! $article->body !!}</p>
        </article>
        <a href="/admin/articles" class="btn btn-secondary ms-2"><span data-feather="arrow-left" class="mb-1"></span>Back</a>
        <a href="/admin/articles/{{ $article->slug }}/edit" class="btn btn-warning ms-2"><span data-feather="edit" class="mb-1"></span>Edit</a>
        <hr>
    </div>
</div>
@endsection
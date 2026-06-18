@extends('admin.layouts.main')

@section('container')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Article</h1>
</div>
<div class="col-lg-8">

    <form method="POST" action="/admin/articles/{{ $article->slug }}" enctype="multipart/form-data" class="mb-5">
        @method('put')
        @csrf
        @if ($admin == true)
                <div class="mb-3">
                    <label for="user_id" class="form-label">User</label>
                    <select name="user_id" class="form-select">
                        @foreach ($users as $useri)
                            @if (old('user_id', $article->user_id) == $useri->id)
                                <option value="{{ $useri->id }}" selected>{{ $useri->name }}</option>
                            @else
                                <option value="{{ $useri->id }}">{{ $useri->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            @else
                <input type="hidden" name="user_id" value="{{ $user->id }}"> 
            @endif
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" autofocus value="{{ old('title', $article->title) }}">
            @error('title')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="slug" class="form-label">Slug</label>
            <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $article->slug) }}">
        </div>
        <div class="mb-3">
            <label for="video" class="form-label">Video link</label>
            <input type="text" class="form-control" id="video" name="video" value="{{ old('video', $article->video) }}">
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" class="form-select">
                @foreach ($categories as $category)
                    @if (old('category_id', $article->category_id) == $category->id)
                        <option value="{{ $category->id }}" selected>{{ $category->name }}</option>
                    @else
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endif
                @endforeach
            </select>
        </div>
        {{-- <div class="mb-3">
            <label for="team_id" class="form-label">Writer</label>
            <select name="team_id" class="form-select">
                @foreach ($teams as $team)
                    @if (old('team_id', $article->team_id) == $team->id)
                        <option value="{{ $team->id }}" selected>{{ $team->name }}</option>
                    @else
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endif
                @endforeach
            </select>
        </div> --}}
        <div class="mb-3">
            <label for="thumbnail" class="form-label">Image</label>
            <input type="hidden" name="oldThumbnail" value="{{ $article->thumbnail }}">
            @if ($article->thumbnail)
                <img src="/{{ $article->thumbnail }}" class="img-preview img-fluid mb-3 col-sm-5 d-block">
            @else    
                <p>no image.</p>
            @endif
            <input class="form-control @error('thumbnail') is-invalid @enderror" type="file" id="thumbnail" name="thumbnail" onchange="previewImage()">
            @error('thumbnail')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="body" class="form-label">Body</label>
            @error('body')
                <p class="text-danger">{{ $message }}</p>
            @enderror
            <input id="body" type="hidden" name="body" value="{{ old('body', $article->body) }}">
            <trix-editor input="body"></trix-editor>
        </div>
        <a href="/admin/articles" class="btn btn-secondary ms-2">Cancel</a>
        <button type="submit" class="btn btn-primary ms-2">Update</button>
    </form>
</div>

<script>
    const title = document.querySelector('#title');
    const slug = document.querySelector('#slug');

    title.addEventListener('change', function() {
        fetch('/admin/articles/checkSlug?title=' +title.value)
        .then(response => response.json())
        .then(data => slug.value = data.slug)
    });

    document.addEventListener('trix-file-accept', function(e) {
        e.priventDefault()
    });

    function previewImage() {
        const thumbnail = document.querySelector('#thumbnail');
        const imgPreview = document.querySelector('.img-preview');

        imgPreview.style.display = 'block';

        const oFReader = new FileReader();
        oFReader.readAsDataURL(thumbnail.files[0]);

        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
        }
    }
</script>
@endsection
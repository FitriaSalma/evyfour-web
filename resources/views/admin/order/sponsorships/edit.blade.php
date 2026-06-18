@extends('admin.layouts.main')

@section('container')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Sponsorship</h1>
</div>
<h5 class="mb-3">Sponsor name : {{ $sponsorship->name }}</h5>
<div class="col-lg-8 mb-5">

    <form method="POST" action="/admin/sponsorships/{{ $sponsorship->id }}" enctype="multipart/form-data" class="mb-5">
        @method('put')
        @csrf
        
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" autofocus value="{{ old('title', $sponsorship->title) }}">
            @error('title')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        {{-- <div class="mb-3">
            <label for="showtimes" class="form-label">Showtimes</label>
            <input type="text" class="form-control @error('showtimes') is-invalid @enderror" id="showtimes" name="showtimes" autofocus value="{{ old('showtimes', $sponsorship->showtimes) }}">
            @error('showtimes')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" name="price" autofocus value="{{ old('price', $sponsorship->price) }}">
            @error('price')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div> --}}
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" autofocus value="{{ old('description', $sponsorship->description) }}">
            @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="team_id" class="form-label">Responsible</label>
            <select name="team_id" class="form-select">
                @foreach ($teams as $team)
                    @if (old('team_id', $sponsorship->team_id) == $team->id)
                        <option value="{{ $team->id }}" selected>{{ $team->name }}</option>
                    @else
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endif
                @endforeach
            </select>
        </div>
        
        
        <a href="/admin/sponsorships/{{ $sponsorship->id }}" class="btn btn-secondary ms-2">Cancel</a>
        <button type="submit" class="btn btn-primary ms-2">Submit</button>
    </form>
</div>

{{-- <script>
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
</script> --}}
@endsection
@extends('admin.layouts.main')

@section('container')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Create New {{ $type->name }} Service</h1>
    {{-- <p>{{ $type->id }}</p> --}}
</div>
<div class="col-lg-8">

    <form method="POST" action="/admin/services" enctype="multipart/form-data" class="mb-5">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" autofocus value="{{ old('name') }}">
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div>

            <input type="hidden" name="type_id" value="{{ $type->id }}">
        </div>
        {{-- <div class="mb-3">
            <label for="type_id" class="form-label">Type</label>
            <select name="type_id" class="form-select">
                @foreach ($types as $type)
                    @if (old('type_id') == $type->id)
                        <option value="{{ $type->id }}" selected>{{ $type->name }}</option>
                    @else
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endif
                @endforeach
            </select>
        </div> --}}
        <div class="mb-3">
            <label for="price_min" class="form-label">Minimum Price</label>
            <input type="text" class="form-control @error('price_min') is-invalid @enderror" name="price_min" autofocus value="{{ old('price_min') }}">
            @error('price_min')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="pricemax" class="form-label">Maximum Price</label>
            <input type="text" class="form-control @error('price_max') is-invalid @enderror" name="price_max" autofocus value="{{ old('price_max') }}">
            @error('price_max')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" cols="30" rows="10" autofocus>{{ old('description') }}</textarea>
            {{-- <input type="textarea" class="form-control @error('description') is-invalid @enderror" id="description" name="description" autofocus value="{{ old('description') }}"> --}}
            @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <a href="/admin/services/list/{{ $typeSlug }}" class="btn btn-secondary ms-2">Cancel</a>
        <button type="submit" class="btn btn-primary ms-2">Submit</button>
    </form>
</div>

<script>
    // const title = document.querySelector('#title');
    // const slug = document.querySelector('#slug');

    // title.addEventListener('change', function() {
    //     fetch('/admin/articles/checkSlug?title=' +title.value)
    //     .then(response => response.json())
    //     .then(data => slug.value = data.slug)
    // });

    // document.addEventListener('trix-file-accept', function(e) {
    //     e.priventDefault()
    // });

    // function previewImage() {
    //     const thumbnail = document.querySelector('#thumbnail');
    //     const imgPreview = document.querySelector('.img-preview');

    //     imgPreview.style.display = 'block';

    //     const oFReader = new FileReader();
    //     oFReader.readAsDataURL(thumbnail.files[0]);

    //     oFReader.onload = function(oFREvent) {
    //         imgPreview.src = oFREvent.target.result;
    //     }
    // }
</script>
@endsection
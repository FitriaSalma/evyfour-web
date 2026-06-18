@extends('admin.layouts.main')

@section('container')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Add New Type Service</h1>
</div>
<div class="col-lg-8">

    <form method="POST" action="/admin/services/type" enctype="multipart/form-data" class="mb-5">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" autofocus value="{{ old('name') }}">
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="slug" class="form-label">Slug</label>
            <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug') }}">
        </div>
        <div class="mb-3">
            <label for="logo" class="form-label">Logo link name</label>
            <input type="text" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" autofocus value="{{ old('logo') }}">
            @error('logo')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" cols="30" rows="10" autofocus value="{{ old('description') }}"></textarea>
            {{-- <input type="textarea" class="form-control @error('description') is-invalid @enderror" id="description" name="description" autofocus value="{{ old('description') }}"> --}}
            @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <a href="/admin/services" class="btn btn-secondary ms-2">Cancel</a>
        <button type="submit" class="btn btn-primary ms-2">Submit</button>
    </form>
</div>

<script>
    const name = document.querySelector('#name');
    const slug = document.querySelector('#slug');

    name.addEventListener('change', function() {
        fetch('/admin/services/type/checkSlug?name=' +name.value)
        .then(response => response.json())
        .then(data => slug.value = data.slug)
    });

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
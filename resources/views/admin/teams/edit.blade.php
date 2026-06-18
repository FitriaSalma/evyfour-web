@extends('admin.layouts.main')

@section('container')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Team</h1>
</div>
<div class="col-lg-8">

    <form method="POST" action="/admin/teams/{{ $team->id }}" enctype="multipart/form-data" class="mb-5">
        @method('put')
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" autofocus value="{{ old('name', $team->name) }}">
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="section" class="form-label">Section</label>
            <input type="text" class="form-control @error('section') is-invalid @enderror" id="section" name="section" autofocus value="{{ old('section', $team->section) }}">
            @error('section')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3"> 
            <label for="gender" class="form-label @error('gender') is-invalid @enderror">Gender</label><br>
            <input type="radio" id="laki-laki" name="gender" value="Laki-laki" {{ (old('gender', $team->gender) == 'Laki-laki') ? 'checked' : '' }}>
            <label for="laki-laki" class="me-3">Laki-laki</label>
            <input type="radio" id="perempuan" name="gender" value="Perempuan" {{ (old('gender', $team->gender) == 'Perempuan') ? 'checked' : '' }}>
            <label for="perempuan">Perempuan</label><br>
            {{-- <select id="gender" name="gender">
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select> --}}
            @error('gender')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" autofocus value="{{ old('phone', $team->phone) }}">
            @error('phone')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" autofocus value="{{ old('address', $team->address) }}">
            @error('address')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <a href="/admin/teams" class="btn btn-secondary ms-2">Cancel</a>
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
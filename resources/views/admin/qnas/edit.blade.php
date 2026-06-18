@extends('admin.layouts.main')

@section('container')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Question & Answer</h1>
</div>
<div class="col-lg-8">

    <form method="POST" action="/admin/qnas/{{ $qna->id }}" enctype="multipart/form-data" class="mb-5">
        @method('put')
        @csrf
       
        <div class="mb-3">
            <label for="name" class="form-label">Question:</label>
            <textarea name="question" class="form-control @error('question') is-invalid @enderror" cols="30" rows="5" >{{ old('question', $qna->question) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Answer:</label>
            <textarea name="answer" class="form-control @error('question') is-invalid @enderror" cols="30" rows="5" >{{ old('question', $qna->answer) }}</textarea>
        </div>
        <a href="/admin/qnas" class="btn btn-secondary ms-2">Cancel</a>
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
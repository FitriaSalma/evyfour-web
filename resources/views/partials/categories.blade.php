{{-- <h2>Category</h2>
<div class="mt-3">
    @foreach ($categories as $category)
        <p><a href="/article?category={{ $category->slug }}">{{ $category->name }}</a></p>
    @endforeach
</div> --}}
<div class="">
    <h2 class="text-center mb-3">CATEGORY LIST</h2>
    @foreach ($categories as $category)
    <h5><a href="/article?category={{ $category->slug }}">{{ $category->name }}</a></h5>
    @endforeach
</div>
<hr>
@extends('admin.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
      <div>
        <h1 class="h2">Articles </h1>
        <span class="fw-bold">{{ $title }}{{ $category }}</span>
      </div>  
      {{-- <div> --}}

        {{-- <span class="ms-auto fw-bold me-3 btn" data-bs-toggle="dropdown">Category List<i class="ms-1 bi bi-caret-down-fill"></i></span> --}}
        <ul class="dropdown-menu">
          @foreach ($categories as $category)
          <li>

            <a href="/admin/articles/?category={{ $category->slug }}" class="ms-3 text-decoration-none text-dark">{{ $category->name }}</a>
            {{-- <form action="/admin/articles/category">
              <input type="hidden" name="category" value="{{ $category->slug }}">
              <button class="btn" type="submit"><li class="ms-1">{{ $category->name }}</li></button>
              
            </form> --}}
          </li>
          @endforeach
          <li>
            <form action="/logout" method="POST">
              @csrf
              <button type="submit" class="dropdown-item"><i class="bi bi-plus-circle-fill me-1"></i>Add Category</button>
            </form>
          </li>
        </ul>
        {{-- <a href="/admin/articles/category/destroy" class="btn btn-danger me-2">Delete Category</a> --}}

      {{-- </div> --}}
    </div>

    @if (session()->has('success'))
    <div class="alert alert-success col-lg-8" role="alert">
      {{ session('success') }}
    </div>
    @endif

    <div class="table-responsive col-lg-8">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th scope="col">No</th>
              <th scope="col">Title</th>
              <th scope="col">Category</th>
              <th scope="col">Writer</th>
              <th scope="col">Date</th>
              {{-- <th scope="col">Action</th> --}}
            </tr>
          </thead>
          <tbody>
            @foreach ($articles as $article)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $article->title }}</td>
                <td>{{ $article->category->name }}</td>
                <td>{{ $article->user->name }}</td>
                <td>{{ $article->created_at->format('d-m-Y') }}</td>
                {{-- <td>
                    <a href="/admin/articles/{{ $article->slug }}" class="badge bg-info"><span data-feather="eye"></span></a>
                    <a href="/admin/articles/{{ $article->slug }}/edit" class="badge bg-warning"><span data-feather="edit"></span></a>
                    <form action="/admin/articles/{{ $article->slug }}" method="post" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="badge bg-danger border-0" onclick="return confirm('Are you sure delete artilce {{ $article->title }}? ')"><span data-feather="trash"></span></button>
                    </form>
                </td> --}}
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    
      <a href="/admin/articles" class="btn btn-secondary me-2"><span data-feather="arrow-left" class="mb-1"></span> Back</a>
      <a href="/admin/articles/create" class="btn btn-primary me-2"><span data-feather="printer" class="mb-1"></span> Print</a>
      
      <div class="mb-5"></div>
@endsection
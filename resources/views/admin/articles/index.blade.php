@extends('admin.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
      <div>
        <h1 class="h2">Articles </h1>
        <span class="fw-bold">{{ $title }}{{ $categoryname }}</span>
      </div>  
      {{-- <div> --}}

        <span class="ms-auto fw-bold me-3 btn" data-bs-toggle="dropdown">Category List<i class="ms-1 bi bi-caret-down-fill"></i></span>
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
            {{-- <form action="/admin/articles/category" method="POST">
              @csrf --}}
              <a href="/admin/articles/category/create" class="btn"><i class="bi bi-plus-circle-fill me-1"></i>Add New Category</a>

              {{-- <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#myModal"><i class="bi bi-plus-circle-fill me-1"></i>Add Category</button> --}}
            {{-- </form> --}}
          </li>
        </ul>

        <div class="modal" id="myModal" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                {{-- <p>Category name</p> --}}
                <form action="/admin/articles/category" method="POST">
                  @csrf
                  <div class="mb-3">
                    <label for="title" class="form-label">Category name</label>
                    <input type="text" name="name" class="form-control" id="myInput">
                    {{-- <input type="hidden" class="form-control" id="slug" name="slug" value="{{ old('slug') }}"> --}}
                  </div>
                  <div class="mb-3">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug') }}">
                  </div>
                  <button type="button" class="btn btn-secondary ms-2" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-primary ms-2">Save</button>
                </form>
              </div>
              <div class="modal-footer">
                <script>
                  //category slug
                  const name = document.querySelector('#name');
                  const slug = document.querySelector('#slug');

                  name.addEventListener('change', function() {
                      fetch('/admin/articles/category/checkSlug?name=' +name.value)
                      .then(response => response.json())
                      .then(data => slug.value = data.slug)
                  });
                </script>
              </div>
            </div>
          </div>
        </div>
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
              @can('admin')
              <th scope="col">Writer</th>
              @endcan
              <th scope="col">Date</th>
              <th scope="col">Action</th>
              {{-- <th scope="col">Hide</th> --}}
            </tr>
          </thead>
          <tbody>
            @foreach ($articles as $article)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $article->title }}</td>
                <td>{{ $article->category->name }}</td>
                @can('admin')
                <td>{{ $article->user->name }}</td>
                @endcan
                <td>{{ $article->created_at->format('d-m-Y') }}</td>
                <td>
                    <a href="/admin/articles/{{ $article->slug }}" class="badge bg-info"><span data-feather="eye"></span></a>
                    <a href="/admin/articles/{{ $article->slug }}/edit" class="badge bg-warning"><span data-feather="edit"></span></a>
                    <form action="/admin/articles/{{ $article->slug }}" method="post" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="badge bg-danger border-0" onclick="return confirm('Are you sure delete artilce {{ $article->title }}? ')"><span data-feather="trash"></span></button>
                    </form>
                </td>
                {{-- <td>
                  <script>
                    var a = 'show';
                    var sbtn = document.querySelector("show");
                    sbtn.addEvenListener("click", showButton);
                    function showButton() {

                      if (a == 'show') {
                        a = 'hidden';
                        sbtn.innerHTML = '<span data-feather="square"></span>';
                      } else {
                        a = 'show';
                        sbtn.innerHTML = '<span data-feather="check-square"></span>';
                      }
                    }
                  </script>
                  <button class="badge bg-secondary border-0" id="show" onclick="showButton()"><span data-feather="square"></span></button>
                  <a href="/admin/articles/{{ $article->slug }}" class="badge bg-secondary"><span data-feather="square"></span></a>
                </td> --}}
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @if ( $index == 'category')
      {{-- <p>{{ $categoryslug }}</p> --}}
        <a href="/admin/articles" class="btn btn-success me-2"><span data-feather="file-text" class="mb-1"></span> All Article</a>
        
        @if (count($articles) == 0) 
          <form action="/admin/articles/category/{{ $categoryslug->id }}" method="post" class="d-inline">
            @method('delete')
            @csrf
            <button class="btn btn-danger me-2" onclick="return confirm('Are you sure delete category {{ $categoryslug->name }} and all articles by category {{ $categoryslug->name }}? ')"><span data-feather="trash" class="mb-1"></span>Delete Category</button>
          </form>
        @endif
        {{-- <a href="/admin/articles/category/destroy" class="btn btn-danger me-2"><span data-feather="trash" class="mb-1"></span> Delete Category</a> --}}
      @else
        {{-- <a href="/admin/articles/category/create" class="btn btn-primary me-2"><span data-feather="plus" class="mb-1"></span> Add New Category</a> --}}

        <a href="/admin/articles/create" class="btn btn-primary ms-2"><span data-feather="plus" class="mb-1"></span> Create New Article</a>
        {{-- <a href="/admin/articles/report" class="btn btn-success ms-2"><span data-feather="clipboard" class="mb-1"></span> Report</a> --}}
      @endif

     <div class="mb-5"></div>

      <script>
        var myModal = document.getElementById('myModal')
        var myInput = document.getElementById('myInput')

        myModal.addEventListener('shown.bs.modal', function () {
          myInput.focus()
        })

        
      </script>
@endsection
@extends('admin.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
      <div>
        <h1 class="h2">{{ $type->name }} Services</h1>
        {{-- <span class="fw-bold">{{ $type }}</span> --}}
      </div>  
      {{-- <div> --}}

        {{-- <span class="ms-auto fw-bold me-3 btn" data-bs-toggle="dropdown">Service List<i class="ms-1 bi bi-caret-down-fill"></i></span>
        <ul class="dropdown-menu">
          @foreach ($services as $service)
          <li>

            <a href="/admin/services" class="ms-3 text-decoration-none text-dark">{{ $service->name }}</a>
            <form action="/admin/articles/category">
              <input type="hidden" name="category" value="{{ $category->slug }}">
              <button class="btn" type="submit"><li class="ms-1">{{ $category->name }}</li></button>
              
            </form>
          </li> 
          @endforeach
          <li>
            <form action="/logout" method="POST">
              @csrf
              <button type="submit" class="dropdown-item"><i class="bi bi-plus-circle-fill me-1"></i>Add Category</button>
            </form>
          </li>
        </ul>
        <a href="/admin/articles/category/destroy" class="btn btn-danger me-2">Delete Category</a> --}}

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
              <th scope="col">Name</th>
              <th scope="col">Price Min</th>
              <th scope="col">Price Max</th>
              {{-- <th scope="col">Description</th> --}}
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($services as $service)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $service->name }}</td>
                <td>
                  @if ($service->price_min == 0)
                      -
                  @else
                  @currency($service->price_min)
                  @endif
                </td>
                <td>
                  @if ($service->price_max == null)
                      -
                  @else
                  @currency($service->price_max)
                  @endif
                </td>
                {{-- <td>{{ $service->description }}</td> --}}
                <td>
                    <a href="/admin/services/{{ $service->id }}" class="badge bg-info"><span data-feather="eye"></span></a>
                    <a href="/admin/services/{{ $service->id }}/edit" class="badge bg-warning"><span data-feather="edit"></span></a>
                    @php
                        $cekclear = $clears->where('service_id', $service->id)->count();
                    @endphp
                    @if ($cekclear != 0)
                      <button class="badge bg-danger border-0" onclick="myFunction()"><span data-feather="trash"></span></button>
                      <script>
                      function myFunction() {
                        alert("This service cannot be deleted because there is an order in progress");
                      }
                      </script>
                    @else
                    <form action="/admin/services/{{ $service->id }}" method="post" class="d-inline">
                      @method('delete')
                      @csrf
                      <button class="badge bg-danger border-0" onclick="return confirm('Are you sure delete service {{ $service->name }}? ')"><span data-feather="trash"></span></button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{-- @if ( $index == 'category') --}}
        {{-- <a href="/admin/articles" class="btn btn-success me-2">All Article</a>
        <a href="/admin/articles/category/destroy" class="btn btn-danger me-2">Delete Category</a> --}}
      {{-- @else --}}
      <a href="/admin/services" class="btn btn-secondary ms-2"><span data-feather="arrow-left" class="mb-1"></span> Back</a>
      @if (count($services) == 0)
        @if (count($orders) != 0)
          <button class="btn btn-danger ms-2" onclick="myFunction()"><span data-feather="trash" class="mb-1"></span> Delete Type</button>
          <script>
              function myFunction() {
                alert("This type cannot be deleted because there is an order by this type");
              }
          </script>
        @else
        <form action="/admin/services/type/{{ $type->id }}" method="post" class="d-inline">
          @method('delete')
          @csrf
          <button class="btn btn-danger ms-2" onclick="return confirm('Are you sure delete type service {{ $type->name }}? ')"><span data-feather="trash" class="mb-1"></span> Delete Type</button>
        </form>
        @endif
      @endif
      <a href="/admin/services/create/{{ $type->slug }}" class="btn btn-primary ms-2"><span data-feather="plus" class="mb-1"></span> Add New Service</a>
      {{-- @endif --}}
@endsection
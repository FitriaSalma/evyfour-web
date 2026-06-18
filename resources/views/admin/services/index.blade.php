@extends('admin.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
        <h1 class="h2">Services</h1>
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
              <th scope="col">Service Type</th>
              {{-- <th scope="col">Amount</th> --}}
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($types as $type)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $type->name }}</td>
                {{-- <td>{{ $type->amount }}</td> --}}
                <td>
                    <a href="/admin/services/list/{{ $type->slug }}" class="badge bg-info btn"><span data-feather="eye"></span> See the List</a>
                    {{-- <a href="/admin/articles/{{ $article->slug }}/edit" class="badge bg-warning"><span data-feather="edit"></span></a> --}}
                    {{-- <form action="/admin/services/type/{{ $type->id }}" method="post" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="badge bg-danger border-0 " onclick="return confirm('Are you sure delete type service {{ $type->name }} and all services by type {{ $type->name }}? ')"><span data-feather="trash"></span></button>
                    </form> --}}
                </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <a href="/admin/services/type/create" class="btn btn-primary ms-2"><span data-feather="plus" class="mb-1"></span> Add New Type</a>
@endsection
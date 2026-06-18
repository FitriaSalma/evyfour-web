@extends('admin.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
        <h1 class="h2">Question & Answer</h1>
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
              <th scope="col">Question</th>
              <th scope="col">Answer</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($qnas as $qna)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $qna->question }}</td>
                <td>{{ $qna->answer }}</td>
                <td>
                    {{-- <a href="/admin/qnas/{{ $qna->id }}" class="badge bg-info"><span data-feather="eye"></span></a> --}}
                    <a href="/admin/qnas/{{ $qna->id }}/edit" class="badge bg-warning"><span data-feather="edit"></span></a>
                    <form action="/admin/qnas/{{ $qna->id }}" method="post" class="d-inline">
                      @method('delete')
                      @csrf
                      <button class="badge bg-danger border-0" onclick="return confirm('Are you sure delete question {{ $qna->question }}? ')"><span data-feather="trash"></span></button>
                    </form>
                </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <a href="/admin/qnas/create" class="btn btn-primary me-2"><span data-feather="plus" class="mb-1"></span> Add New Q&A</a>
@endsection
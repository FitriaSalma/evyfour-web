@extends('admin.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
        <h1 class="h2">Teams</h1>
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
              <th scope="col">Section</th>
              <th scope="col">Address</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($teams as $team)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $team->name }}</td>
                <td>{{ $team->section }}</td>
                <td>{{ $team->address }}</td>
                <td>
                    <a href="/admin/teams/{{ $team->id }}" class="badge bg-info"><span data-feather="eye"></span></a>
                    <a href="/admin/teams/{{ $team->id }}/edit" class="badge bg-warning"><span data-feather="edit"></span></a>
                    <form action="/admin/teams/{{ $team->id }}" method="post" class="d-inline">
                      @method('delete')
                      @csrf
                      <button class="badge bg-danger border-0" onclick="return confirm('Are you sure delete team member {{ $team->name }}? ')"><span data-feather="trash"></span></button>
                    </form>
                </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <a href="/admin/teams/create" class="btn btn-primary me-2"><span data-feather="plus" class="mb-1"></span> Add New Team</a>
@endsection
@extends('admin.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
        <h1 class="h2">Users</h1>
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
              <th scope="col">Email</th>
              <th scope="col">Role</th>
              <th scope="col">Status</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                  @if ($user->is_admin == 1)
                    Admin
                  @else
                    Writer
                  @endif
                </td>
                <td>
                  @if ($user->allowed == 1)
                    Allowed
                    <form action="/admin/users/{{ $user->id }}" method="post" class="d-inline">
                      @method('put')
                      @csrf
                      <input type="hidden" name="allowed" value="0">
                      <input type="hidden" name="mess" value="blocked">
                      <button class="btn btn-link p-0 border-0"><i class="bi bi-stop-circle-fill"></i></button>
                    </form>
                  @else
                    Blocked
                    <form action="/admin/users/{{ $user->id }}" method="post" class="d-inline">
                      @method('put')
                      @csrf
                      <input type="hidden" name="allowed" value="1">
                      <input type="hidden" name="mess" value="allowed">
                      <button class="btn btn-link p-0 border-0"><i class="bi bi-play-circle-fill"></i></button>
                    </form>
                  @endif
                </td>
                <td>
                  @if ($user->is_admin == 0)
                  @php
                        // $cekclear = $clears->where('service_id', $service->id)->count();

                      $articlex = $articles->where('user_id', $user->id)->count();
                      // echo $articles;
                  @endphp
                    @if ($articlex != 0)
                      <button class="badge bg-danger border-0" onclick="myFunction()"><span data-feather="trash"></span></button>
                      <script>
                          function myFunction() {
                            alert("This user cannot be deleted because there is an articel writed by this user");
                          }
                      </script>
                    @else
                      <form action="/admin/users/{{ $user->id }}" method="post" class="d-inline">
                      @method('delete')
                      @csrf
                      <button class="badge bg-danger border-0" onclick="return confirm('Are you sure delete user {{ $user->name }}? ')"><span data-feather="trash"></span></button>
                      </form> 
                    @endif
                    {{-- <a href="/admin/users/{{ $user->id }}" class="badge bg-info"><span data-feather="eye"></span></a> --}}
                    {{-- <a href="/admin/users/{{ $user->id }}/edit" class="badge bg-warning"><span data-feather="edit"></span></a> --}}
                  @endif
                </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{-- <a href="/admin/users/create" class="btn btn-primary">Create New Article</a> --}}
@endsection
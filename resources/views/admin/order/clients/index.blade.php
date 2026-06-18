@extends('admin.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
        <h1 class="h2">Order</h1>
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
              <th scope="col">ID</th>
              <th scope="col">Client</th>
              <th scope="col">Order Date</th>
              {{-- <th scope="col">Contact</th> --}}
              <th scope="col">Type Service</th>
              <th scope="col">Price</th>
              <th scope="col">Responsible</th>
              <th scope="col">Status</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->name }}</td>

                <td>{{ $order->created_at->format('d-m-Y') }}</td>
                {{-- <td>{{ $order->contact }}</td> --}}
                <td>{{ $order->type->name }}</td>
                <td>@currency($order->price)</td>
                @if ($order->team_id == 0)
                  <td>
                    <button class="badge bg-success border-0" data-bs-toggle="dropdown">Choose<i class="ms-1 bi bi-caret-down-fill"></i></button>
                    {{-- <span class="badge bg-success" data-bs-toggle="dropdown">Add</span> --}}
                    <ul class="dropdown-menu">
                      @foreach ($teams as $team)
                      <li>
                        <form action="/admin/order/responsible/{{ $order->id }}" method="post" class="d-inline">
                          @method('put')
                          @csrf
                          <input type="hidden" name="team_id" value="{{ $team->id }}">
                          <button class="btn btn-link text-decoration-none text-black my-0">
                            <small>{{ $team->name }}</small>
                          </button>
                          {{-- border border-success border-2 --}}
                        </form>
                        {{-- <a href="/admin/articles/?category={{ $category->slug }}" class="ms-3 text-decoration-none text-dark">{{ $category->name }}</a> --}}
                      </li>
                      @endforeach
                    </ul>
                  </td>
                @else
                  <td>{{ $order->team->name }}
                    
                  @endif
              </td>
                <td>
                  @if ($order->confirmed == 0)                
                    <p class="text-danger d-inline"><i class="bi bi-clock"></i></p>
                    {{-- @php $cek = '1' @endphp --}}
                    <form action="/admin/order/confirm/{{ $order->id }}" method="post" class="d-inline">
                      @method('put')
                      @csrf
                      <input type="hidden" name="confirmed" value="1">
                      <button class="badge bg-success border-0 ms-1"><i class="bi bi-caret-right-fill"></i></button>
                    </form>
                  @else
                    @if ($order->clear == 0)
                      {{-- @php  $cek = '2'   @endphp --}}
                      <p class="text-warning d-inline"><i class="bi bi-arrow-repeat"></i></p>
                        {{-- <button class="badge bg-success border-0">Finish</button> --}}
                        <form action="/admin/order/finish/{{ $order->id }}" method="post" class="d-inline">
                          @method('put')
                          @csrf
                          <input type="hidden" name="clear" value="1">
                          <button class="badge bg-success border-0 ms-1"><i class="bi bi-check-lg"></i></button>
                        </form>
                    @else
                        {{-- @php  $cek = '3'   @endphp --}}
                        <p class="text-success mb-0">Clear<i class="bi bi-check"></i></p>
                    @endif
                  @endif
                </td>
                <td>
                  {{-- @if ($cek == 1)
                    <form action="/admin/order/confirm/{{ $order->id }}" method="post" class="d-inline">
                      @method('put')
                      @csrf
                      <input type="hidden" name="confirmed" value="1">
                      <button class="badge bg-success border-0">Confirm</button>
                    </form>
                  @else
                    @if ($cek == 2)
                      <form action="/admin/order/finish/{{ $order->id }}" method="post" class="d-inline">
                        @method('put')
                        @csrf
                        <input type="hidden" name="clear" value="1">
                        <button class="badge bg-success border-0">Finish</button>
                      </form>
                    @endif
                  @endif --}}
                    <a href="/admin/orders/{{ $order->id }}" class="badge bg-info my-0"><span data-feather="eye"></span></a>
                    {{-- <a href="/admin/orders/{{ $order->id }}/edit" class="badge bg-warning"><span data-feather="edit"></span></a> --}}
                    <form action="/admin/orders/{{ $order->id }}" method="post" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="badge bg-danger border-0" onclick="return confirm('Are you sure delete {{ $order->name }},s order? ')"><span data-feather="trash"></span></button>
                    </form>
                </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{-- <a href="/admin/orders/create" class="btn btn-primary ms-2"><span data-feather="plus" class="mb-1"></span> Create New Article</a> --}}
      <a href="/admin/orders/report" class="btn btn-success ms-2"><span data-feather="clipboard" class="mb-1"></span> Report</a>
      {{-- <a href="/admin/orders/create" class="btn btn-primary">Create New Order</a> --}}
@endsection
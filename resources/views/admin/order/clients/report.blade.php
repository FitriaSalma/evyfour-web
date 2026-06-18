@extends('admin.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
      <div>  
        <h1 class="h2">Order</h1>
        @if ($list == 'filter')
          @if ($vorder != null)
          <h5>{{ $vorder->created_at->format('F-Y') }}</h5>
          @endif
        @endif
      </div>  
      <div>
        <span class="ms-auto fw-bold btn" data-bs-toggle="dropdown">Filter<i class="ms-1 bi bi-caret-down-fill"></i></span>
        <ul class="dropdown-menu dropdown-year">
          @foreach ($years as $year)
          <li>
            {{-- @php $month = 01 @endphp --}}
            <a href="/admin/orders/report/filter/?month=01&year={{ $year }}" class="ms-3 text-decoration-none text-dark">January {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 02 @endphp --}}
            <a href="/admin/orders/report/filter/?month=02&year={{ $year }}" class="ms-3 text-decoration-none text-dark">February {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 03 @endphp --}}
            <a href="/admin/orders/report/filter/?month=03&year={{ $year }}" class="ms-3 text-decoration-none text-dark">March {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 04 @endphp --}}
            <a href="/admin/orders/report/filter/?month=04&year={{ $year }}" class="ms-3 text-decoration-none text-dark">April {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 05 @endphp --}}
            <a href="/admin/orders/report/filter/?month=05&year={{ $year }}" class="ms-3 text-decoration-none text-dark">May {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 06 @endphp --}}
            <a href="/admin/orders/report/filter/?month=06&year={{ $year }}" class="ms-3 text-decoration-none text-dark">June {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 07 @endphp --}}
            <a href="/admin/orders/report/filter/?month=07&year={{ $year }}" class="ms-3 text-decoration-none text-dark">July {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 08 @endphp --}}
            <a href="/admin/orders/report/filter/?month=08&year={{ $year }}" class="ms-3 text-decoration-none text-dark">August {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 09 @endphp --}}
            <a href="/admin/orders/report/filter/?month=09&year={{ $year }}" class="ms-3 text-decoration-none text-dark">September {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 10 @endphp --}}
            <a href="/admin/orders/report/filter/?month=10&year={{ $year }}" class="ms-3 text-decoration-none text-dark">October {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 11 @endphp --}}
            <a href="/admin/orders/report/filter/?month=11&year={{ $year }}" class="ms-3 text-decoration-none text-dark">November {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 12 @endphp --}}
            <a href="/admin/orders/report/filter/?month=12&year={{ $year }}" class="ms-3 text-decoration-none text-dark">December {{ $year }}</a>
          </li>
          @endforeach

        {{-- </ul>
        <span class="ms-auto fw-bold me-3 btn" data-bs-toggle="dropdown">Year<i class="ms-1 bi bi-caret-down-fill"></i></span>
        <ul class="dropdown-menu dropdown-year">
          @foreach ($years as $year)
          <li>
            <a href="/admin/" class="ms-3 text-decoration-none text-dark">{{ $year }}</a>
          </li>
          @endforeach
        </ul> --}}
      </div>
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
              <th scope="col">Client</th>
              <th scope="col">Order Date</th>
              {{-- <th scope="col">Contact</th> --}}
              <th scope="col">Type Service</th>
              <th scope="col">Price</th>
              {{-- <th scope="col">Responsible</th> --}}
              <th scope="col">Status</th>
              {{-- <th scope="col">Action</th> --}}
            </tr>
          </thead>
          <tbody>
            @foreach ($orders as $order)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $order->name }}</td>

                <td>{{ $order->created_at->format('d-m-Y') }}</td>
                <td>{{ $order->type->name }}</td>
                <td>@currency($order->price)</td>
                {{-- @if ($order->team_id == 0)
                  <td>-
                  </td>
                @else
                  <td>{{ $order->team->name }}
                  @endif
              </td> --}}
                <td>
                  @if ($order->confirmed == 0)                
                    <p class="text-danger d-inline"><i class="bi bi-clock"></i> Waiting</p>
                    {{-- @php $cek = '1' @endphp --}}
                    {{-- <form action="/admin/order/confirm/{{ $order->id }}" method="post" class="d-inline">
                      @method('put')
                      @csrf
                      <input type="hidden" name="confirmed" value="1">
                      <button class="badge bg-success border-0 ms-1"><i class="bi bi-caret-right-fill"></i></button>
                    </form> --}}
                  @else
                    @if ($order->clear == 0)
                      {{-- @php  $cek = '2'   @endphp --}}
                      <p class="text-warning d-inline"><i class="bi bi-arrow-repeat"></i> On progress</p>
                        {{-- <button class="badge bg-success border-0">Finish</button> --}}
                        {{-- <form action="/admin/order/finish/{{ $order->id }}" method="post" class="d-inline">
                          @method('put')
                          @csrf
                          <input type="hidden" name="clear" value="1">
                          <button class="badge bg-success border-0 ms-1"><i class="bi bi-check-lg"></i></button>
                        </form> --}}
                    @else
                        {{-- @php  $cek = '3'   @endphp --}}
                        <p class="text-success mb-0">Clear<i class="bi bi-check"></i></p>
                    @endif
                  @endif
                </td>
                {{-- <td>
                    <a href="/admin/orders/{{ $order->id }}" class="badge bg-info my-0"><span data-feather="eye"></span></a>
                    <form action="/admin/orders/{{ $order->id }}" method="post" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="badge bg-danger border-0" onclick="return confirm('Are you sure delete {{ $order->name }},s order? ')"><span data-feather="trash"></span></button>
                    </form>
                </td> --}}
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <a href="/admin/orders/" class="btn btn-secondary ms-2"><span data-feather="arrow-left" class="mb-1"></span>Back</a>
      @if ($list == 'filter')
        <a href="/admin/orders/report" class="btn btn-danger ms-2"><span data-feather="x" class="mb-1"></span>Clear Filter</a>
        <a href="/admin/orders/report/print?p=filter&month={{ $vorder->created_at->format('m') }}&year={{ $vorder->created_at->format('Y') }}" target="_BLANK" class="btn btn-warning ms-2"><span data-feather="printer" class="mb-1"></span> Print PDF</a>
      @else
        <a href="/admin/orders/report/print?p=all" target="_BLANK" class="btn btn-warning ms-2"><span data-feather="printer" class="mb-1"></span> Print PDF</a>
      @endif
      {{-- <p>{{ $vorder->created_at->format('F-Y') }}</p> --}}
      {{-- <button onclick="window.print();" class="btn btn-warning ms-2"><span data-feather="printer" class="mb-1"></span> Print PDF</button> --}}
      
@endsection
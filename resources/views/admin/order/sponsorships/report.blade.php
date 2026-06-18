@extends('admin.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
      <div>
        <h1 class="h2">Sponsorship</h1>
      </div>
      <div>
        <span class="ms-auto fw-bold btn" data-bs-toggle="dropdown">Filter<i class="ms-1 bi bi-caret-down-fill"></i></span>
        <ul class="dropdown-menu dropdown-year">
          @foreach ($years as $year)
          <li>
            {{-- @php $month = 01 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=01&year={{ $year }}" class="ms-3 text-decoration-none text-dark">January {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 02 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=02&year={{ $year }}" class="ms-3 text-decoration-none text-dark">February {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 03 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=03&year={{ $year }}" class="ms-3 text-decoration-none text-dark">March {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 04 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=04&year={{ $year }}" class="ms-3 text-decoration-none text-dark">April {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 05 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=05&year={{ $year }}" class="ms-3 text-decoration-none text-dark">May {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 06 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=06&year={{ $year }}" class="ms-3 text-decoration-none text-dark">June {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 07 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=07&year={{ $year }}" class="ms-3 text-decoration-none text-dark">July {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 08 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=08&year={{ $year }}" class="ms-3 text-decoration-none text-dark">August {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 09 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=09&year={{ $year }}" class="ms-3 text-decoration-none text-dark">September {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 10 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=10&year={{ $year }}" class="ms-3 text-decoration-none text-dark">October {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 11 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=11&year={{ $year }}" class="ms-3 text-decoration-none text-dark">November {{ $year }}</a>
          </li>
          <li>
            {{-- @php $month = 12 @endphp --}}
            <a href="/admin/sponsorships/report/filter/?month=12&year={{ $year }}" class="ms-3 text-decoration-none text-dark">December {{ $year }}</a>
          </li>
          @endforeach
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
              <th scope="col">Name</th>
              <th scope="col">Date</th>
              <th scope="col">Title</th>
              <th scope="col">Price</th>
              {{-- <th scope="col">Responsible</th> --}}
              <th scope="col">Status</th>
              {{-- <th scope="col">Action</th> --}}
            </tr>
          </thead>
          <tbody>
            @foreach ($sponsorships as $sponsorship)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $sponsorship->name }}</td>
                {{-- <td>{{ $sponsorship->contact }}</td> --}}
                <td>{{ $sponsorship->created_at->format('d-m-Y') }}</td>
                <td>{{ $sponsorship->title }}</td>
                <td>@currency($sponsorship->price)</td>
                {{-- @if ($sponsorship->team_id == 0)
                  <td>-
                  </td>
                @else
                  <td>{{ $sponsorship->team->name }}
                  </td>
                @endif --}}
                <td>
                  @if ($sponsorship->confirmed == 0)                
                    {{-- @php  $cek = '1'   @endphp --}}
                    <p class="text-danger d-inline"><i class="bi bi-clock"></i> Waiting</p>
                    {{-- <form action="/admin/sponsor/confirm/{{ $sponsorship->id }}" method="post" class="d-inline">
                      @method('put')
                      @csrf
                      <input type="hidden" name="confirmed" value="1">
                      <button class="badge bg-success border-0 ms-1"><i class="bi bi-caret-right-fill"></i></button>
                    </form> --}}
                  @else
                    @if ($sponsorship->clear == 0)
                        {{-- @php  $cek = '2'   @endphp --}}
                        <p class="text-warning d-inline"><i class="bi bi-arrow-repeat"></i> On progress</p>
                        {{-- <button class="badge bg-success border-0">Finish</button> --}}
                        {{-- <form action="/admin/sponsor/finish/{{ $sponsorship->id }}" method="post" class="d-inline">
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
                {{-- <td> --}}
                  {{-- @if ($cek == 1)
                    <form action="/admin/sponsor/confirm/{{ $sponsorship->id }}" method="post" class="d-inline">
                      @method('put')
                      @csrf
                      <input type="hidden" name="confirmed" value="1">
                      <button class="badge bg-success border-0">Confirm</button>
                    </form>
                  @else
                    @if ($cek == 2)
                    <form action="/admin/sponsor/finish/{{ $sponsorship->id }}" method="post" class="d-inline">
                      @method('put')
                      @csrf
                      <input type="hidden" name="clear" value="1">
                      <button class="badge bg-success border-0">Finish</button>
                    </form>
                    @endif
                  @endif --}}
                    {{-- <a href="/admin/sponsorships/{{ $sponsorship->id }}" class="badge bg-info"><span data-feather="eye"></span></a>
                    <form action="/admin/sponsorships/{{ $sponsorship->id }}" method="post" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="badge bg-danger border-0" onclick="return confirm('Are you sure delete {{ $sponsorship->name }},s sponsorship ? ')"><span data-feather="trash"></span></button>
                    </form>
                </td> --}}
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <a href="/admin/sponsorships/" class="btn btn-secondary ms-2"><span data-feather="arrow-left" class="mb-1"></span>Back</a>
      @if ($list == 'filter')
        <a href="/admin/sponsorships/report" class="btn btn-danger ms-2"><span data-feather="x" class="mb-1"></span>Clear Filter</a>
        <a href="/admin/sponsorships/report/print?p=filter&month={{ $vsponsor->created_at->format('m') }}&year={{ $vsponsor->created_at->format('Y') }}" target="_BLANK" class="btn btn-warning ms-2"><span data-feather="printer" class="mb-1"></span> Print PDF</a>
      @else
        <a href="/admin/sponsorships/report/print?p=all" target="_BLANK" class="btn btn-warning ms-2"><span data-feather="printer" class="mb-1"></span> Print PDF</a>
      {{-- <a href="/admin/sponsorships/report" class="btn btn-warning ms-2"><span data-feather="printer" class="mb-1"></span> PDF</a> --}}
      @endif
      {{-- <button onclick="window.print();" class="btn btn-warning ms-2"><span data-feather="printer" class="mb-1"></span> Print PDF</button> --}}
@endsection
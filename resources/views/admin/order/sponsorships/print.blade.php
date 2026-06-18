<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Evyfour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    {{-- <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

    <!-- Custom styles for this template -->
    <link href="/css/dashboard.css" rel="stylesheet">

    <!-- Trix Editor -->
    <link rel="stylesheet" type="text/css" href="/css/trix.css">
    <script type="text/javascript" src="/js/trix.js"></script>

    <style>
      trix-toolbar [data-trix-button-group="file-tools"] {
        display: none;
      }
    </style> 
  </head>
  <div class="container">

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <div class="text-center" style="width: 100%">  
        <h1 class="h2">Laporan Sponsorship</h1>
        @if ($p->name != 'all')    
          @if ($vsponsor != null)
            <h4>{{ $vsponsor->created_at->format('F Y') }}</h4>
          @endif
        @endif
        <h5>Media Evyfour</h5>
        {{-- <p>{{ $p->name }}</p> --}}
      </div>  
      
    </div>

    @if (session()->has('success'))
    <div class="alert alert-success col-lg-8" role="alert">
      {{ session('success') }}
    </div>
    @endif
    <div class="col-lg-12">
        <table class="table table-sm table-bordered">
          <thead>
            <tr>
              <th scope="col">No</th>
              <th scope="col">Client</th>
              <th scope="col">Date</th>
              <th scope="col">Title</th>
              <th scope="col">Price</th>
              {{-- <th scope="col">Responsible</th> --}}
              <th scope="col">Status</th>
              {{-- <th scope="col">Action</th> --}}
            </tr>
          </thead>
          <tbody>
            @if ($p->name == 'all')
              @php
                  $allsponsor = $sponsorships;
              @endphp
            @else
              @php
                  $allsponsor = $sponsorshipsf;
              @endphp
            @endif
            @foreach ($allsponsor as $sponsorship)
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
                  <p class="d-inline">Waiting</p>
                  {{-- <form action="/admin/sponsor/confirm/{{ $sponsorship->id }}" method="post" class="d-inline">
                    @method('put')
                    @csrf
                    <input type="hidden" name="confirmed" value="1">
                    <button class="badge bg-success border-0 ms-1"><i class="bi bi-caret-right-fill"></i></button>
                  </form> --}}
                @else
                  @if ($sponsorship->clear == 0)
                      {{-- @php  $cek = '2'   @endphp --}}
                      <p class="d-inline">On progress</p>
                      {{-- <button class="badge bg-success border-0">Finish</button> --}}
                      {{-- <form action="/admin/sponsor/finish/{{ $sponsorship->id }}" method="post" class="d-inline">
                        @method('put')
                        @csrf
                        <input type="hidden" name="clear" value="1">
                        <button class="badge bg-success border-0 ms-1"><i class="bi bi-check-lg"></i></button>
                      </form> --}}
                  @else
                      {{-- @php  $cek = '3'   @endphp --}}
                      <p class="d-inline">Clear</p>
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
      
      <script>
        window.print();
      </script>
  </div>

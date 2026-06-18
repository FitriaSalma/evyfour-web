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
        <h1 class="h2">Nota Pesanan Layanan</h1>
        {{-- @if ($vorder != null)
        <h4>{{ $vorder->created_at->format('F Y') }}</h4>
        @endif --}}
        <h5>Media Evyfour</h5>
        {{-- <p>{{ $p->name }}</p> --}}
      </div>  
      
    </div>

    <div class="d-flex flex-row mb-3">
      <div class="m-0 col-sm-6">
        <table style="width: 100%">
          <tr>
            <td>Id</td>
            <td>:</td>
            <td>{{ $order->id }}</td>
          </tr>
          <tr>
            <td>Nama Klien</td>
            <td>:</td>
            <td>{{ $order->name }}</td>
          </tr>
          <tr>
            <td>No Hp</td>
            <td>:</td>
            <td>{{ $order->contact }}</td>
          </tr>
          <tr>
            <td>Nama Layanan</td>
            <td>:</td>
            <td>{{ $order->service->name }}</td>
          </tr>
          <tr>
            <td>Jenis Layanan</td>
            <td>:</td>
            <td>{{ $order->type->name }}</td>
          </tr>
        </table>
      </div>
      {{-- <div class="m-0 col-sm-6">
        <table style="width: 100%">
          <tr>
            <td>jhgdjhgfk</td>
            <td>:</td>
            <td>afsaf</td>
          </tr>
        </table>
      </div> --}}
    </div>


    @if (session()->has('success'))
    <div class="alert alert-success col-lg-8" role="alert">
      {{ session('success') }}
    </div>
    @endif
    <div class="col-lg-12">
        <table class="table table-sm table-bordered border-dark">
          <thead>
            <tr>
              <th scope="col">No</th>
              <th scope="col">Tanggal</th>
              <th scope="col">Harga</th>
              {{-- <th scope="col">Responsible</th> --}}
              {{-- <th scope="col">Status</th> --}}
              {{-- <th scope="col">Action</th> --}}
            </tr>
          </thead>
          <tbody>
            {{-- @if ($p->name == 'all')
              @php
                  $allorder = $orders;
              @endphp
            @else
              @php
                  $allorder = $ordersf;
              @endphp
            @endif --}}
            @foreach ($timetable as $time)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $time->created_at->format('d-m-Y') }}</td>
                <td>@currency($time->price)</td>
                {{-- <td>{{ $time->status }}</td> --}}
                
            </tr>
            @endforeach
            
          </tbody>
          
          <tfoot>
            <tr class="fw-bold">
              <td colspan="2" class="text-end">Harga Akhir :</td>
              <td colspan="2">@currency($order->price)</td>
            </tr>
          </tfoot>
        </table>
      </div>
      
      <script>
        window.print();
      </script>
  </div>

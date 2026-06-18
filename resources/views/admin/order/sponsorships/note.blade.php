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
  <div class="container col-md-6">

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <div class="text-center" style="width: 100%">  
        <h1 class="h2">Nota Sponsorship</h1>
        @if ($p->name != 'all')    
          @if ($vsponsor != null)
            <h4>{{ $vsponsor->created_at->format('F Y') }}</h4>
          @endif
        @endif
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
            <td>{{ $sponsorship->id }}</td>
          </tr>
          <tr>
            <td>Nama Klien</td>
            <td>:</td>
            <td>{{ $sponsorship->name }}</td>
          </tr>
          <tr>
            <td>No Hp</td>
            <td>:</td>
            <td>{{ $sponsorship->contact }}</td>
          </tr>
          <tr>
            <td>Judul</td>
            <td>:</td>
            <td>{{ $sponsorship->title }}</td>
          </tr>
          <tr>
            <td>Deskripsi</td>
            <td>:</td>
            <td>{{ $sponsorship->description }}</td>
          </tr>
          <tr>
            <td>Tanggal Pesan</td>
            <td>:</td>
            <td>{{ $sponsorship->created_at->format('j F Y | H:i') }}</td>
          </tr>
          <tr>
            <td>Jumlah Tayang</td>
            <td>:</td>
            <td>
              @switch($sponsorship->showtimes)
                  @case(3)
                  8 kali
                      @break
                  @case(2)
                  6 kali
                      @break
                  @default
                  1 kali
              @endswitch
            </td>
          </tr>
          <tr>
            <td>Harga</td>
            <td>:</td>
            <td>@currency($sponsorship->price)</td>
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
    
    {{-- <div class="col-lg-12">
        <table class="table table-sm table-bordered">
          <thead>
            <tr>
              <th scope="col">No</th>
              <th scope="col">Tanggal Acara</th>
              <th scope="col">Nama Acara</th>
              <th scope="col">Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($timetable as $time)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $time->date->date->format('d-m-Y') }}</td>
              <td>{{ $time->date->name }}</td>
              
            @endforeach
          </tbody>
          <tfoot>
            <tr class="fw-bold">
              <td colspan="2" class="text-end">Harga :</td>
              <td colspan="2">@currency($sponsorship->price)</td>
            </tr>
          </tfoot>
        </table>
    </div> --}}
      
      <script>
        window.print();
      </script>
  </div>

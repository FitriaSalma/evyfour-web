@extends('layouts.main')

@section('container')
<div class="col-md-12">
    {{-- @if (session()->has('success'))
        <div class="alert alert-success col-lg-8" role="alert">
        {{ session('success') }}
        </div>
    @endif --}}
    <h1 class="mb-2">Benefits and Goals</h1>
    <div class="mb-3">
        <p class="text-justify">Ada banyak manfaat dan keuntungan yang dapat diperoleh dari pembuatan konten berbasis digital dan pengembangan media bagi suatu perusahaan/institusi.</p>
        <ul>
            <li>Mempromosikan nama perusahaan/institusi baik kepada masyarakat sekitar maupun masyarakat global.</li>
            <li>Dapat menyediakan informasi yang lengkap mengenai suatu perusahaan/institusi meliputi visi dan misi hingga produk dan layanan yang diberikan oleh perusahaan/institusi yang bersangkutan.</li>
            <li>Meningkatkan citra perusahaan/institusi di masyarakat luas dengan desain yang menarik dan interaktif.</li>
        </ul>
        {{-- <p>Jika tertarik atau sekedar ingin tanya-tanya silakan kontak ke nomor {{ $show->phone }} atau klik tombol dibawah ini:</p> --}}
    </div>
    <hr>
    <h1 class="mb-3">Our Works</h1>
    <div class="row">
        @foreach ($works as $work)
            <div class="col-md-6">
              @if ($work->link == null)
              <img src="/{{ $work->image }}" alt="{{ $work->name }}" class="img-fluid rounded">
              @else
              <iframe controls width="100%" height="200" src="https://www.youtube.com/embed/{{ $work->link }}" frameborder="0"></iframe>
              @endif
              <small class="text-center">{{ $work->name }}</small>
            </div>
        @endforeach
      </div>
    <hr>
    <h1 class="mb-3">Our Clients</h1>

    <div class="owl-carousel owl-theme mt-5">
      @foreach ($clients as $client)
            <div class="text-center item">
              @if ($client->logo != null)
                <div class="" style="max-width: 130px">
                  <img src="/img/logo/{{ $client->logo }}" alt="{{ $client->name }}" class="rounded-circle" style="height: 100px; width: 100px;">
                  {{-- <small>{{ $client->name }}</small> --}}
                </div>
              @endif
            </div>
      @endforeach
    </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.green.min.css"/>
  <script>
  jQuery(document).ready(function($){
    $('.owl-carousel').owlCarousel({
      loop:true,
      margin:10,
      nav:true,
      responsive:{
        0:{
          items:1
        },
        600:{
          items:3
        },
        1000:{
          items:5
        }
      }
    })
  })
  </script>
    {{-- <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        @foreach ($clients as $client)
          @if ($client->logo != null)
            <div class="" style="max-width: 130px">
              <div class="carousel-item {{ ($client->id == "1") ? 'active' : '' }}" data-bs-interval="10000">
                <div class="text-center">
                  <img src="/img/logo/{{ $client->logo }}" alt="{{ $client->name }}" class="d-block w-100" style="height: 100px; width: 100px;">
                  <small>{{ $client->name }}</small>
                </div>
              </div>
            </div>
          @endif
        @endforeach
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div> --}}

      {{-- <div class="d-flex justify-content-around">
        @foreach ($clients as $client)
            <div class="col-md-3 text-center">
              @if ($client->logo != null)
                <div class="" style="max-width: 130px">
                  <img src="/img/logo/{{ $client->logo }}" alt="{{ $client->name }}" class="rounded-circle" style="height: 100px; width: 100px;">
                  <small>{{ $client->name }}</small>
                </div>
              @endif
            </div>
        @endforeach
      </div> --}}
      <br>
    <hr>
</div>
@endsection
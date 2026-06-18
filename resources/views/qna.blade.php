@extends('layouts.main')

@section('container')
<div class="col-md-12">
    {{-- @if (session()->has('success'))
        <div class="alert alert-success col-lg-8" role="alert">
        {{ session('success') }}
        </div>
    @endif --}}
    <h1 class="mb-2">Question and Answer</h1>
    <div class="mb-3">
        <p class="text-justify">Pertanyaan yang sering ditanyakan:</p>
       
        <div class="list-group">
        @foreach ($qnas as $qna)
        <div class="list-group-item">
          {{-- <button type="button" class="btn btn-plus dark {{ $qna->id }}" onclick="myFunction()"> --}}
            {{-- <i class="bi bi-plus-circle-fill"></i> --}}
            <i class="bi bi-arrow-right-circle-fill me-2"></i>
        {{-- </button> --}}
          Q: {{ $qna->question }}
          <div id={{ $qna->id }} >
          A: {{ $qna->answer }}
          </div>
        </div>
        <script>
            // var v = JSON.parse("{{ json_encode($qna->id) }}");
            // document.write(v)
            
        function myFunction() {
          var x = document.getElementById(v);
          if (x.style.display == "none") {
            x.style.display = "block";
          } else {
            x.style.display = "none";
          }
        }
        </script>
        @endforeach
        </div>
    </div>
    <hr>
    
    <h1 class="mb-3">Reviews</h1>

    @if ($reviews->count())
        @foreach ($reviews as $review)
            <ul class="nav flex mb-1">
                
                <li class="me-3">
                    <a href="#" style="color: white">
                        <button class="btn rounded-circle bg-dark bi bi-person-fill" style="color: white"></button>
                        {{-- {{ $social->name }} --}}
                    </a>
                {{-- <i class=" rounded-circle btn-primary"> --}}
                </i>
                <li>
                    <small class="fw-bold">{{ $review->order->name }}</small><br>
                    <small style="margin-top: -5px;" class="position-absolute">
                        {{ $review->type->name }}
                    </small>
                </li>
            </ul>
            <ul class="nav flex">
                <li>
                    @for ($i = 0; $i < $review->rating ; $i++)
                        <i class="bi bi-star-fill"></i>
                    @endfor
                    @for ($i = 5; $i > $review->rating; $i--)
                        <i class="bi bi-star"></i>
                    @endfor
                    <small class="text-muted ms-2">{{ $review->created_at->diffForHumans() }}</small>
                </li>
            </ul>
            @if ($review->message != null)    
                <p>"{{ $review->message }}"</p>
            @endif
        @endforeach
    @else
        <p class="text-center fs-4">No review yet.</p>
    @endif
    <br>
    <hr>
    
</div>
@endsection
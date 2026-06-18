@extends('login.layout')

@section('container')
 <div class="row justify-content-center">
  {{-- @if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif --}}
    {{-- <div class="col-lg-5"> --}}
        <main class="form-signin w-100 m-auto">
          <form action="/register" method="POST">
            @csrf
            <h1 class="h3 mb-3 fw-normal">Registration Admin</h1>
        
            <div class="form-floating mb-2">
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Name" value="{{ old('name') }}">
                <label for="name">Name</label>
                @error('name')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                @enderror
            </div>
            <div class="form-floating">
              <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="name@example.com" value="{{ old('email') }}">
              <label for="email">Email address</label>
                @error('email')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                @enderror
            </div>
            <div class="form-floating">
              <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Password">
              <label for="password">Password</label>
                @error('password')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                @enderror
            </div>
            <button class="mt-3 w-100 btn btn-lg btn-primary" type="submit">Register</button>
            <div class="mt-1">
              <small><a href="" class="btn">Back to Home</a></small>
              <small><a href="/login" class="btn">Login</a></small>
            </div>
            {{-- <p class="mt-5 mb-3 text-muted">&copy; 2017–2022</p> --}}
          </form>
        </main>

    {{-- </div> --}}
 </div>

@endsection
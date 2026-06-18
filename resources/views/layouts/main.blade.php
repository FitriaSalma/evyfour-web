<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Evyfour | {{ $page }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    {{-- Bootstrap icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/css/style.css">
  </head>
  <body>
    
    @include('layouts.navbar')
    @if ($page == 'Home')
      @include('layouts.jumbotron')
    @endif
    <div class="container {{ ($page != "Home") ? 'mt-5' : 'mt-4' }} px-3">
      <div class="row">
        <div class="{{ ($page == "Home") ? 'mh mt-5' : 'col-md-8' }}">
          @yield('container')
        </div>
        @if ($page != "Form" && $page != "Home")
          <div class="side-content col-md-4">
            <div class="position-sticky">
              @include('partials.dates')
              @if ($title != "Sponsorship")    
                @include('partials.articles')
                @include('partials.categories')
              @endif
            </div>
          </div>
        @endif 
      </div>
    </div>
    @if ($page != "Form")
      @include('layouts.footer')
    @endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
    <script src="/js/navbar.js"></script>
  </body>
</html>
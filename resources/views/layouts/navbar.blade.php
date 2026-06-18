<nav class="navbar navbar-expand-lg navbar-dark {{ ($page !== "Home") ? 'bg-dark' : 'navbar-home' }} sticky-top">
    <div class="container">
      <a class="navbar-brand" href="/"><img src="/img/logo.png" alt="Evyfour" style="height: 30px"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item mx-2">
            <a class="nav-link {{ ($page === "Home") ? 'active' : '' }}" href="/">HOME</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link {{ ($page === "Service") ? 'active' : '' }}" href="/service">SERVICE</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link {{ ($page === "Portfolio") ? 'active' : '' }}" href="/portfolio">PORTFOLIO</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link {{ ($page === "Article") ? 'active' : '' }}" href="/article">ARTICLE</a>
          </li>
          {{-- <li class="nav-item mx-2">
            <a class="nav-link {{ ($page === "Merchandise") ? 'active' : '' }}" href="/merchandise">MERCHANDISE</a>
          </li> --}}
          <li class="nav-item mx-2">
            <a class="nav-link {{ ($page === "About") ? 'active' : '' }}" href="/about">ABOUT</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link {{ ($page === "QnA") ? 'active' : '' }}" href="/qna">Q&A</a>
          </li>
          <li class="nav-item ms-2 dropdown">
            {{-- @auth 
              <button type="button" class="btn btn-info btn-border-radius rounded-pill" data-bs-toggle="dropdown">ADMIN</button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="/admin">Dashboard</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-out-right"></i> Logout</button>
                  </form>
                </li>
              </ul>
            @else --}}
              <button type="button" class="btn btn-warning btn-border-radius rounded-pill" data-bs-toggle="dropdown">CHANNEL</button>
              <ul class="dropdown-menu">
                @foreach ($channels as $channel)
                  <li>
                    <a class="dropdown-item" href="{{ $channel->link }}">{{ $channel->name }}
                      {{-- <span></span> --}}
                    </a>
                  </li>
                @endforeach
                
                {{-- <li><a class="dropdown-item" href="#">Instagram</a></li>
                <li><a class="dropdown-item" href="#">Tiktok</a></li>
                <li><a class="dropdown-item" href="#">Spotify</a></li> --}}
                <li><hr class="dropdown-divider"></li>
              @auth
                <li><a class="dropdown-item" href="/admin"><i class="bi bi-door-open-fill"></i> Dashboard</a></li>
                <li>
                  <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-out-right"></i> Logout</button>
                  </form>
                </li>
              @else
                <li><a class="dropdown-item" href="/login"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
              @endauth
            </ul>
          </li>
          {{-- <li class="nav-item">
            <a class="nav-link disabled">Disabled</a>
          </li> --}}
        </ul>
      </div>
    </div>
</nav>
<div class="container-fluid jumbotron">
    <div class="container">
        <div class="container content">
            <div class="row">
                <div class="my-5 col-md-6 con-text">
                    <h1 class="text-light mb-3 home-text">{{ $show->quotes }}</h1>
                    <a href="/service" class="btn btn-warning rounded-pill m-2">
                        <h5 style="margin: 3px 7px;">ORDER SERVICE</h5>
                    </a>
                    <a href="/service/sponsorship" class="btn btn-warning rounded-pill m-2">
                        <h5 style="margin: 3px 7px;">JOIN SPONSOR</h5>
                    </a>
                </div>
                <div class="my-5 col-md-6 text-center video">
                    {{-- <video src="https://www.youtube.com/embed/0R-tkdX8UUw"></video> --}}
                    <iframe controls class="home-video" src="https://www.youtube.com/embed/{{ $show->video }}" frameborder="0" allow="autoplay"></iframe>
                    {{-- <iframe width="426" height="240" src="{{ show->video }}"></iframe> --}}
                </div>
            </div>
        </div>
    
        <div class="container text-center bg-light py-4 col-lg-10 rounded service-panel">
            <h2>SERVICE</h2>
            <div class="row">
                @foreach ($types as $type)
                <div class="col-sm-3">
                    <a href="/service/{{ $type->slug }}">
                        <button class="btn rounded-circle bg-warning" style="height: 90px; width: 90px;">
                            <i class="bi-{{ $type->logo }}" style="font-size: 3rem;"></i>
                        </button>
                    </a>
                    <h5>{{ $type->name }}</h5>
                </div>
                @endforeach
            </div>
        </div>
        <hr class="hruj">
    </div>
</div>
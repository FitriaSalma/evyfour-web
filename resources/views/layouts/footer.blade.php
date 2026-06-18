<div class="footer bg-secondary py-5 text-light">
    <div class="container">
        <div class="row">
            <div class="col-md-5 ml-5">
                <h4>Evyfour</h4>
                <p>{{ $show->footer }}</p>
            </div>
            <div class="col-md-4">
                <h4 class="text-center">CONTACT US</h4>
                <div class="d-flex justify-content-center">
                    <ul class="nav flex-column">
                        @foreach ($contacts as $contact)
                        {{-- <i class="bi bi-tiktok col-sm-4"></i>
                        <p class="mx-0 col-sm-8"></p>  --}}
                        <li class="mb-2">
                            <a href="#" style="color: white">
                                <button class="btn rounded-circle text-bg-light bi bi-{{ $contact->image }}"></button>
                                {{-- <span data-feather="tiktok" class="align-text-bottom"></span> --}}
                                <small class="p-1">{{ $contact->name }}</small>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <h4>FOLLOW US</h4>
                    <ul class="d-flex justify-content-evenly nav">
                        @foreach ($socials as $social)
                        <li class="text-center text-decoration-none mb-2">
                            <a href="{{ $social->link }}" style="color: white">
                                <button class="btn rounded-circle text-bg-light bi bi-{{ $social->image }}"></button>
                                {{-- {{ $social->name }} --}}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="text-center mt-3">
                    <a href="/about" class="btn rounded-pill text-bg-light">
                        <h5 style="margin: 3px 7px;">COMMENT</h5>
                    </a>
                </div>
            </div>
        </div>

        <hr class='mx-5'>
        <div class="text-center">
            <p>@evyfour | 2023</p>
        </div>
    </div>
</div>
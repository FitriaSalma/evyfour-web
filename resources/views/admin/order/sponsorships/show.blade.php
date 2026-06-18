@extends('admin.layouts.main')

@section('container')
<div class="container mt-4">
    <div class="col-lg-8">
        <h5>Sponsorship Detail</h5>
        <table>
            <tr>
                <td>Sponsor ID </td>
                <td> : </td>
                <td><p class="mb-0 ms-2 fw-bold"> {{ $sponsorship->id }}</p></td>
            </tr>
            <tr>
                <td>Sponsor name </td>
                <td> : </td>
                <td><p class="mb-0 ms-2 fw-bold"> {{ $sponsorship->name }}</p></td>
            </tr>
            <tr>
                <td>Contact </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $sponsorship->contact }}</p></td>
            </tr>
            <tr>
                <td>Order date </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $sponsorship->created_at->format('j F Y | H:i') }}</p></td>
            </tr>

            <tr>
                <td>Title </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $sponsorship->title }}</p></td>
            </tr>
            <tr>
                <td>Showtimes </td>
                <td> : </td>
                <td><p class="mb-0 ms-2">
                    @if (old('showtimes') == "1")
                    6-8 kali tayang
                    @else
                        @if (old('showtimes') == "2")
                        3-6 kali tayang
                        @else
                        1 kali tayang
                        @endif
                    @endif
                </p></td>
            </tr>
            <tr>
                <td>Price </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> @currency($sponsorship->price)</p></td>
            </tr>
            <tr>
                <td>Description </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $sponsorship->description }}</p></td>
            </tr>
            <tr>
                <td>Responsible </td>
                <td> : </td>
                <td>
                @if ($sponsorship->team_id != 0)
                    <p class="mb-0 ms-2"> {{ $sponsorship->team->name }}</p>
                @endif
                </td>
            </tr>
            <tr>
                <td>Status </td>
                <td> : </td>
                <td>
                @if ($sponsorship->confirmed == 0)     
                    @php  $cek = '1'   @endphp
                    <p class="mb-0 ms-2 text-danger"> Waiting</p>
                @else
                    @if ($sponsorship->clear == 0)
                        @php  $cek = '2'   @endphp
                        <p class="mb-0 ms-2 text-warning"> On progress</p>
                    @else
                        @php  $cek = '3'   @endphp
                        <p class="mb-0 ms-2 text-success d-inline"> Clear</p>
                    @endif
                @endif
                    {{-- <button class="badge bg-transparent text-black border-0 d-inline" data-bs-toggle="dropdown"><i class="bi bi-caret-down-fill"></i></button>
                    <ul class="dropdown-menu">
                    <form action="/admin/sponsor/confirm/{{ $sponsorship->id }}" method="post" class="d-inline">
                        @method('put')
                        @csrf
                        <li>
                          <input type="hidden" name="confirm" value="0">
                          <input type="hidden" name="clear" value="0">
                          <button type="submit" class="btn btn-link text-decoration-none text-black my-0">
                            <small> Waiting</small>
                          </button>
                        
                        </li>
                        <li>
                          <input type="hidden" name="confirm" value="1">
                          <input type="hidden" name="clear" value="0">
                          <button class="btn btn-link text-decoration-none text-black my-0">
                            <small> On progress</small>
                          </button>
                        </li>
                    </form>
                    </ul> --}}
                </td>
            </tr>
            @if($sponsorship->clear == 1)
                <tr>
                    <td>Clear date </td>
                    <td> : </td>
                    <td><p class="mb-0 ms-2"> {{ $sponsorship->updated_at->format('j F Y | H:i') }}</p></td>
                </tr>
            @else
                <tr>
                    <td>Update date </td>
                    <td> : </td>
                    <td><p class="mb-0 ms-2"> {{ $sponsorship->updated_at->format('j F Y | H:i') }}</p></td>
                </tr>
            @endif
        </table>
        <br>
        <a href="/admin/sponsorships/" class="btn btn-secondary ms-2 mb-3"><span data-feather="arrow-left" class="mb-1"></span>Back</a>
        @if ($sponsorship->clear == 1)
            
        @else
        <a href="/admin/sponsorships/{{ $sponsorship->id }}/edit" class="btn btn-warning ms-2 mb-3"><span data-feather="edit" class="mb-1"></span>Edit</a>
        @endif
        {{-- <a href="/admin/sponsorships/dates/{{ $sponsorship->id }}" class="btn btn-success ms-2 mb-3"><span data-feather="calendar" class="mb-1"></span>Dates</a> --}}
        <a href="/admin/sponsorships/{{ $sponsorship->id }}/print" target="_BLANK" class="btn btn-success ms-2 mb-3"><span data-feather="printer" class="mb-1"></span>Print</a>
        <form action="/admin/sponsorships/{{ $sponsorship->id }}" method="post" class="d-inline">
            @method('delete')
            @csrf
            {{-- <button class="btn btn-danger ms-2" onclick="return confirm('Are you sure delete sponsorship from {{ $sponsorship->name }}? ')"><span data-feather="trash" class="mb-1"></span></button> --}}
        </form>
        <hr>
    </div>
</div>
@endsection
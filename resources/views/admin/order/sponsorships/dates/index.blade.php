@extends('admin.layouts.main')

@section('container')
<div class="container mt-4">
    <div class="col-lg-8">
        <h5>Sponsorship Detail</h5>
        <table class="table">
            <tr>
                <td>No</td>
                <td>Tanggal Acara</td>
                <td>Nama Acara</td>
                <td>Status</td>
                <td>Aksi</td>
            </tr>
            @switch($sponsorship->showtimes)
                @case(3)
                    @php $r = 8 @endphp
                    @break
                @case(2)
                    @php $r = 5 @endphp
                    @break
                @default
                    @php $r = 1 @endphp
            @endswitch
            @php $no = 1; @endphp

            @foreach ($timetable as $item)
                <tr>
                    <td>{{ $no }}</td>
                    <td>{{ $item->date->date }}</td>
                    <td>{{ $item->date->name }}</td>
                    <td>{{ $item->status }}</td>
                    <td>
                        @if ($sponsorship->clear == 0)
                        <a href="/admin/sponsorships/{{ $sponsorship->id }}/date" class="badge bg-info"><span data-feather="edit"></span>Add Date</a>
                        @endif
                    </td>
                </tr>
                @php $no = $no+1; @endphp
            @endforeach

            @switch(count($timetable))
                @case(1)
                    @php $b = 1 @endphp
                    @break
                @case(2)
                    @php $b = 2 @endphp
                    @break
                @case(3)
                    @php $b = 3 @endphp
                    @break
                @case(4)
                    @php $b = 4 @endphp
                    @break
                @case(5)
                    @php $b = 5 @endphp
                    @break
                @case(6)
                    @php $b = 6 @endphp
                    @break
                @case(7)
                    @php $b = 7 @endphp
                    @break
                @case(8)
                    @php $b = 8 @endphp
                    @break
                @default
                    @php $b = 0 @endphp
            @endswitch

            @for ($i = $b; $i < $r; $i++)
                <tr>
                    <td>{{ $no }}</td>
                    <td> - </td>
                    <td> - </td>
                    <td> - </td>
                    <td>
                        @if ($sponsorship->clear == 0)
                        {{-- <a href="/admin/sponsorships/dates/{{ $sponsorship->id }}/create" class="badge bg-primary"><span data-feather="edit"></span></a> --}}
                        <a href="/admin/sponsorships/dates/{{ $sponsorship->id }}/edit" class="badge bg-warning"><span data-feather="edit"></span></a>
                        @endif
                    </td>
                </tr>
                @php $no = $no+1; @endphp

            @endfor
            
        </table>
        <br>
        <a href="/admin/sponsorships/{{ $sponsorship->id }}" class="btn btn-secondary ms-2 mb-3"><span data-feather="arrow-left" class="mb-1"></span>Back</a>
        @if ($sponsorship->clear == 1)
            
        @else
        <a href="/admin/sponsorships/dates/{{ $sponsorship->id }}/create" class="btn btn-primary ms-2 mb-3"><span data-feather="calendar" class="mb-1"></span>Add Date</a>
        @endif
        <a href="/admin/sponsorships/{{ $sponsorship->id }}/print" class="btn btn-success ms-2 mb-3"><span data-feather="printer" class="mb-1"></span>Print</a>
        <form action="/admin/sponsorships/{{ $sponsorship->id }}" method="post" class="d-inline">
            @method('delete')
            @csrf
            {{-- <button class="btn btn-danger ms-2" onclick="return confirm('Are you sure delete sponsorship from {{ $sponsorship->name }}? ')"><span data-feather="trash" class="mb-1"></span></button> --}}
        </form>
        <hr>
    </div>
</div>
@endsection
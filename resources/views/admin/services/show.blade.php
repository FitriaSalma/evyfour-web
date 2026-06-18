@extends('admin.layouts.main')

@section('container')
<div class="container mt-4">
    <div class="col-lg-8">
        <h5>Service Detail</h5>
        <table>
            <tr>
                <td>Service name </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $service->name }}</p></td>
            </tr>
            <tr>
                <td>Service type </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $service->type->name }}</p></td>
            </tr>
            <tr>
            @if ($service->price_max != null)
                <td>Price range </td>
                <td> : </td>
                <td><p class="mb-0 ms-2">
                    @currency($service->price_min) - @currency($service->price_max)
                </p></td>
            @else
                <td>Price</td>
                <td> : </td>
                <td><p class="mb-0 ms-2">
                    @if ($service->price_min == 0)
                        -
                    @else
                    @currency($service->price_min)
                    @endif    
                </p></td>
            @endif
            </tr>
            <tr>
                <td>Description </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $service->description }}</p></td>
            </tr>
        </table>
        {{-- <h1>{{ $service->name }}</h1>
        <h5>{{ $service->team->name }} | {{ $service->category->name }}</h5>
        @if ($service->thumbnail)
        <div style="max-height:300px; overflow:hidden;">
            <img src="{{ asset('storage/'. $service->thumbnail) }}" alt="{{ $service->title }}" class="img-fluid mt-3">
        </div>
        @else
            <img src="" alt="{{ $service->title }}">
        @endif
        <article>
            <p>{!! $service->body !!}</p>
        </article> --}}
        <br>
        <a href="/admin/services/list/{{ $service->type->slug }}" class="btn btn-secondary ms-2"><span data-feather="arrow-left" class="mb-1"></span>Back</a>
        <a href="/admin/services/{{ $service->id }}/edit" class="btn btn-warning ms-2"><span data-feather="edit" class="mb-1"></span>Edit</a>
        <hr>
    </div>
</div>
@endsection
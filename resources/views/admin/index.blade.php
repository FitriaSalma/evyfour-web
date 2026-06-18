@extends('admin.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
        <h1 class="h2">Welcome, {{ $user->name }}</h1>
        <hr>
    </div>
    {{-- @can('admin') --}}
    <div class="col-lg-8">
        <div>
            <p style="text-align: justify;">{{ $show->body }}</p>
            {{-- <button class="btn btn-warning rounded">Edit</button>
            <button class="btn btn-success rounded">Edit Home Contents</button> --}}
            <hr>
        </div>
        {{-- <div>
            <h5>Footer</h5>
            <p>{{ $show->footer }}</p>
            <button class="btn btn-warning rounded" >Edit</button>
        </div> --}}
    </div>
    {{-- @endcan --}}
@endsection
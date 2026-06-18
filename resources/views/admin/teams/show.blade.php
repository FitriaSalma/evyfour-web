@extends('admin.layouts.main')

@section('container')
<div class="container mt-4">
    <div class="col-lg-8">
        <h5>Team Member Detail</h5>
        <table>
            <tr>
                <td>Name </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $team->name }}</p></td>
            </tr>
            <tr>
                <td>Section </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $team->section }}</p></td>
            </tr>
            <tr>
                <td>Gender </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $team->gender }}</p></td>
            </tr>
            <tr>
                <td>Phone Number </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $team->phone }}</p></td>
            </tr>
            <tr>
                <td>Address </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $team->address }}</p></td>
            </tr>
        </table>
        <br>
        <a href="/admin/teams" class="btn btn-secondary ms-2"><span data-feather="arrow-left" class="mb-1"></span>Back</a>
        <a href="/admin/teams/{{ $team->id }}/edit" class="btn btn-warning ms-2"><span data-feather="edit" class="mb-1"></span>Edit</a>
        <hr>
    </div>
</div>
@endsection
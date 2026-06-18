@extends('layouts.main')

@section('container')
<div class="col-md-12">
    {{-- <h5>{{ $title }}</h5> --}}
    <h1 class="mb-3">Formulir Pendaftaran Sponsorship</h1>
    <form action="/sponsor-form" method="POST" class="mb-5">
        @csrf
        <table style="width: 100%">
            <div class="mb-3">
                <tr>
                    <td><label for="name" class="form-label">Nama</label></td>
                    <td>: </td>
                    <td><input type="text" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Nama" value="{{ old('name') }}"></td>
                </tr>
            </div>
            <div class="mb-3">
                <tr>
                    <td><label for="contact" class="form-label">Nomor HP</label></td>
                    <td>: </td>
                    <td><input type="text" class="form-control @error('contact') is-invalid @enderror" name="contact" placeholder="format: 628*********" value="{{ old('contact') }}"></td>
                </tr>
            </div>
            <div class="mb-3">
                <tr>
                    <td><label for="title" class="form-label">Judul</label></td>
                    <td>: </td>
                    <td><input type="text" class="form-control @error('title') is-invalid @enderror" name="title" placeholder="Nama produk" value="{{ old('title') }}"></td>
                </tr>
            </div>
            <div class="mb-3">
                <tr>
                    <td><label for="title" class="form-label">Layanan</label></td>
                    <td>: </td>
                    <td>
                        @if (old('tes') === 'yes')
                            @if (old('showtimes') == 0)
                                <select name="showtimes" id="showtimes" class="form-select border-danger">
                            @else
                                <select name="showtimes" id="showtimes" class="form-select">
                            @endif
                        @else
                            <select name="showtimes" id="showtimes" class="form-select">
                        @endif
                            <option selected disabled="disabled" value="">Pilih Layanan</option>
                            <option value="1" {{ (old('showtimes') == "1") ? 'selected' : '' }}>6-8 kali tayang | Rp.250.000,-</option>
                            <option value="2" {{ (old('showtimes') == "2") ? 'selected' : '' }}>3-6 kali tayang | Rp.150.000,-</option>
                            <option value="3" {{ (old('showtimes') == "3") ? 'selected' : '' }}>1 kali tayang | Rp.50.000,-</option>
                        </select>
                    </td>
                </tr>
            </div>
            <div class="mb-3">
                <tr>
                    <td class="align-top"><label for="description" class="form-label">Deskripsi</label></td>
                    <td class="align-top">: </td>
                    <td><textarea name="description" class="form-control @error('description') is-invalid @enderror" cols="30" rows="10" placeholder="Pelayanan yang diharapakan (contoh: durasi/waktu tayang)">{{ old('description') }}</textarea></td>
                </tr>
            </div>
            
            <input type="hidden" name="tes" value="yes">
            {{-- <div class="input-group mb-3"> --}}
            @if (old('showtimes') == "1")
                <input type="hidden" class="form-control @error('price') is-invalid @enderror" name="price" value="250000">
            @else
                @if (old('showtimes') == "2")
                    <input type="hidden" class="form-control @error('price') is-invalid @enderror" name="price" value="150000">
                @else
                    <input type="hidden" class="form-control @error('price') is-invalid @enderror" name="price" value="50000">
                @endif
            @endif
             
        @php
            $cus_id = $cus->id + 1;
        @endphp
        <input type="hidden" name="customer_id" value="{{ $cus_id }}">
        <input type="hidden" name="status" id="type_id" value="Sponsorship">

            
        </table>
        <a href="/service/sponsorship" class="btn btn-secondary ms-2">Cancel</a>
        <button type="submit" class="btn btn-primary ms-2">Submit</button>
    </form>
    <hr>
</div>
@endsection

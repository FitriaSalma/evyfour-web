@extends('layouts.main')

@section('container')
<div class="col-md-12">
    {{-- <h5>{{ $title }}</h5> --}}
    <h1>Formulir Pemesanan</h1>
    @if ( $form == 'service')
        <div class="my-3 ms-1">
            <h5>Jenis layanan: {{ $service->type->name }}</h5>
            @if ( $service->price_min != 0)        
                <h6>Nama layanan: {{ $service->name }}</h6>
                <h6>Kisaran harga: @currency($service->price_min)
                    @if ($service->price_max != 0)
                        - @currency($service->price_max)
                    @endif
                </h6>
                {{-- <h6>Nama layanan: </h6><p>{{ $service->description }}</p> --}}
            @endif      
        </div>
    @endif
    <form action="/order-form" method="POST" class="mb-5">
        @csrf
        
    <table style="width: 100%">
        {{-- @if ($message = Session::get('success'))
            <div class="alert alert-success alert-block">
                <button type="button" class="close" data-dismiss="alert">×</button>	
                <strong>{{ $message }}</strong>
            </div>
        @endif --}}
        <div class="mb-3">
            <tr>
                <td><label for="name" class="form-label">Nama</label></td>
                <td>: </td>
                <td>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="personal/company" value="{{ old('name') }}" style="width: 100%">
                </td>
            </tr>
        </div>

        <div class="mb-3">
            <tr>
                <td><label for="contact" class="form-label">Nomor HP</label></td>
                <td>: </td>
                <td>
                    <input type="text" class="form-control @error('contact') is-invalid @enderror" name="contact" placeholder="format: 628*********" value="{{ old('contact') }}">
                </td>
            </tr>
        </div>
        
        @if ( $form == 'service')
        <input type="hidden" name="status" id="status" value="{{ $service->type->name }}">
        <input type="hidden" name="type_id" id="type_id" value="{{ $service->type->id }}">
        <input type="hidden" name="service_id" value="{{ $service->id }}">

            @if ( $service->price_min == 0)
                <div class="mb-3">
                    <tr>
                        <td><label for="title" class="form-label">Judul</label></td>
                        <td>: </td>
                        <td><input type="text" class="form-control @error('title') is-invalid @enderror" name="title" placeholder="optional"></td>
                    </tr>
                </div>
            @else
                {{-- <input type="hidden" name="price" value="{{ $service->price_min }}"> --}}
            @endif

        @else
        <input type="hidden" name="status" id="status" value="{{ $type->name }}">
        <input type="hidden" name="type_id" id="type_id" value="{{ $type->id }}">

        <div class="mb-3">
            <tr>
                <td class="align-top"><label for="typeService" class="form-label">Jenis Layanan</label></td>
                <td class="align-top">: </td>
                <td>
                    @foreach ($types as $vt)
                        <input type="checkbox" name="typeService[]" value="{{ $vt->name }}">
                        <label for="typeService">{{ $vt->name }}</label><br>
                    @endforeach
                    <input type="checkbox" name="typeService[]" value="Other">
                    <label for="typeService">Other</label>
                    </td>
            </tr>
            <br>
        </div>

        <div class="mb-3">
            <tr>
                <td><label for="title" class="form-label">Judul</label></td>
                <td>: </td>
                <td><input type="text" class="form-control @error('title') is-invalid @enderror" name="title" placeholder="optional"></td>
            </tr>
        </div>
        <input type="hidden" name="service_id" value="1">
        @endif
        <div class="mb-3">
            <tr>
                <td><label for="price" class="form-label">Budget</label></td>
                <td>: </td>
                <td><input type="text" class="form-control @error('price') is-invalid @enderror" name="price" placeholder="contoh: 2000000" value="{{ old('price') }}"></td>
            </tr>
        </div>
        {{-- @php
            $stop = false;
        @endphp --}}
        {{-- @foreach ($customers as $customer)
            @if ($customer->contact == old('contact'))
                @php
                    $cus_id = $customer->id;
                    $stop = true;
                @endphp
                <input type="hidden" name="customer_id" value="{{ $customer->id }}">
            @else
                @if ($stop != true)
                    @php
                        $cus_id = $cus->id + 1;
                        $stop = true;
                    @endphp
                    <input type="hidden" name="customer_id" value="{{ $cus_id }}">
                @endif
            @endif
        @endforeach --}}
        @if ($cus == null)
            @php $cus_id = 1; @endphp
        @else
            @php $cus_id = $cus->id + 1; @endphp
        @endif
        <input type="hidden" name="customer_id" value="{{ $cus_id }}">
        @if ($cus == null)
            @php $ord_id = 1; @endphp
        @else
            @php $ord_id = $ord->id + 1; @endphp
        @endif
        <input type="hidden" name="order_id" value="{{ $ord_id }}">

        {{-- @if ($customer->contact != old('contact'))
            @php
                $cus_id = $cus->id + 1;
            @endphp
            <input type="hidden" name="customer_id" value="{{ $cus_id }}">
        @endif --}}

        <div class="my-3">
            <tr>
                <td class="align-top"><label for="description" class="form-label me-3">Deskripsi</label></td>
                <td class="align-top">: </td>
                <td>
                    {{-- <div style="width: 100%"> --}}
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" cols="30" rows="10" placeholder="pelayanan yang diharapkan">{{ old('description') }}</textarea>
                    {{-- </div> --}}
                </td>
            </tr>
        </div>
    </table>


        {{-- @if ( $form == 'service')
        <input type="hidden" name="type_id" id="type_id" value="{{ $service->type->id }}">
        <input type="hidden" name="service_id" value="{{ $service->id }}"> --}}

        {{-- @if ( $service->price_min == 0)
            <div class="mb-3">
                <label for="title" class="form-label ms-3">Judul :</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" placeholder="(optional)">
            </div>
            
        @endif

        @else
        <input type="hidden" name="type_id" id="type_id" value="{{ $type->id }}">

        <div class="mb-3 ms-3">
            <label for="typeService" class="form-label">Jenis Layanan:</label><br>
            @foreach ($types as $vt)
                <input type="checkbox" name="typeService[]" value="{{ $vt->name }}">
                <label for="typeService">{{ $vt->name }}</label><br>
            @endforeach
                <input type="checkbox" name="typeService[]" value="Other">
                <label for="typeService">Other</label><br>
        </div>
        <div class="mb-3">
            <label for="title" class="form-label ms-3">Judul :</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" placeholder="(optional)">
        </div>
        <input type="hidden" name="service_id" value="1">
        @endif
        <div class="mb-3">
            <label for="price" class="form-label ms-3">Budget :</label>
            <input type="text" class="form-control @error('price') is-invalid @enderror" name="price" placeholder="(contoh: 2000000)" value="{{ old('price') }}">        
        </div> --}}
        {{-- <input type="hidden" name="team_id" value="0"> --}}
        {{-- <select name="type_id" class="form-select mb-3">
            <option selected="true" disabled="disabled">Jenis Layanan</option>
         
            @foreach ($types as $type)
                @if (old('type_id') == $type->id)
                    <option value="{{ $type->id }}" selected>{{ $type->name }}</option>
          
                @else
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endif
            @endforeach
        </select> --}}
        {{-- <script>
            function val() {
                d = document.getElementById("select_id").value;
            }
            if (d = )
        {{-- </script> --}}
        {{-- {{ ($page === "Home") ? 'active' : '' }} --}}
        {{-- @if ( $type->id != 1) --}}
            {{-- <input type="hidden" name="tes" value="yes">

            @if (old('tes') === 'yes')
                @if (old('service_id') == 0)
                    <select name="service_id" class="form-select border-danger">
                @else
                <select name="service_id" class="form-select">
                @endif
            @else
                <select name="service_id" class="form-select">
            @endif
                <option selected disabled="disabled" value="">Pilih Layanan</option>
                @foreach ($services as $service)
                    @if (old('service_id') == $service->id)
                        <option value="{{ $service->id }}" selected>{{ $service->name }}</option>
                    @else
                        <option value="{{ $service->id }}">{{ $service->name }}</option>
                    @endif
                @endforeach
            </select> --}}
            {{-- @if (old('service_id') != null)
                @if (old('service_id') == 1)
                <div class="input-group mb-3">
                    <input type="text" class="form-control @error('price') is-invalid @enderror" name="price" placeholder="Jangkauan harga" value="{{ old('price') }}">
                </div>
                @else
                    @foreach ($services as $service)
                        @if ($service->id == old('service_id'))
                            <label for="price">Price range: {{ $service->price_min }}</label>
                        @endif
                    @endforeach
                @endif
            @endif --}}
            {{-- <p>{{ $request }}</p> --}}
        {{-- @if (old('service_id') == 0)
        @error('service_id')
            <div class="invalid-feedback mt-0">
                Selecting a service is required.
            </div>
        @endif --}}
        {{-- @endif --}}

        
        <a href="/service" class="btn btn-secondary ms-2">Cancel</a>
        <button type="submit" class="btn btn-primary ms-2">Submit</button>
    </form>
    <hr>
</div>
@endsection

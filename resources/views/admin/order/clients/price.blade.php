@extends('admin.layouts.main')

@section('container')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Order's Price</h1>
</div>
<h5>Client name : {{ $order->name }}</h5>
<div class="col-lg-8 mb-5">

    <form method="POST" action="/admin/orders/price/{{ $order->id }}/edit" enctype="multipart/form-data" class="mb-5">
        @method('put')
        @csrf
        <div class="mb-3">
            @if ($order->type_id == 1)
                <h6><h6>Service title : {{ $order->title }}</h6></h6>
            @else
                {{-- <select name="service_id" class="form-select"> --}}
                    @foreach ($services as $service)
                        @if (old('service_id', $order->service_id) == $service->id)
                            <h6>Service type : {{ $order->type->name }}</h6>
                            <h6>Service name : {{ $order->service->name }}</h6>
                            {{-- <option value="{{ $service->id }}" selected>{{ $service->name }}</option> --}}
                            @php $pricemin = $service->price_min @endphp
                            @if ($service->price_max != 0)
                                @php $pricemax = $service->price_max @endphp
                            @else
                                @php $pricemax = '' @endphp
                            @endif
                        @else
                            {{-- <option value="{{ $service->id }}">{{ $service->name }}</option> --}}
                        @endif
                    @endforeach
                {{-- </select> --}}
            @endif
        </div>

        
        <div class="mb-3">
            <label for="price" class="form-label">Price
                @if ($pricemin != 0)
                <small class="dissabled">
                    (range: @currency($pricemin) 
                    @if ($order->service->price_max != 0)
                    - @currency($pricemax))
                    @else
                    )
                    @endif 
                </small> 
                @endif
            </label>
            <div class="input-group mb-3">
                <span class="input-group-text" id="basic-addon1">Rp.</span>
                <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" name="price" autofocus value="{{ old('price', $order->price) }} " aria-describedby="basic-addon1">
            @error('price')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
            </div>
        </div>
                @if ($order->confirmed == 0)                
                    <input type="hidden" name="status" value="Waiting">
                @else
                    @if ($order->clear == 0)
                        <input type="hidden" name="status" value="On Progres">
                    @else
                        <input type="hidden" name="status" value="Clear">
                    @endif
                @endif

        <a href="/admin/orders/{{ $order->id }}" class="btn btn-secondary ms-2">Cancel</a>
        <button type="submit" class="btn btn-primary ms-2">Submit</button>
    </form>
</div>

{{-- <script>
    const title = document.querySelector('#title');
    const slug = document.querySelector('#slug');

    title.addEventListener('change', function() {
        fetch('/admin/articles/checkSlug?title=' +title.value)
        .then(response => response.json())
        .then(data => slug.value = data.slug)
    });

    document.addEventListener('trix-file-accept', function(e) {
        e.priventDefault()
    });

    function previewImage() {
        const thumbnail = document.querySelector('#thumbnail');
        const imgPreview = document.querySelector('.img-preview');

        imgPreview.style.display = 'block';

        const oFReader = new FileReader();
        oFReader.readAsDataURL(thumbnail.files[0]);

        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
        }
    }
</script> --}}
@endsection
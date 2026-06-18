@extends('admin.layouts.main')

@section('container')
<div class="container mt-4">
    <div class="col-lg-8">
        <h5>Order Detail</h5>
        <table>
            <tr>
                <td>Order ID</td>
                <td> : </td>
                <td><p class="mb-0 ms-2 fw-bold"> {{ $order->id }}</p></td>
            </tr>
            <tr>
                <td>Client name </td>
                <td> : </td>
                <td><p class="mb-0 ms-2 fw-bold"> {{ $order->name }}</p></td>
            </tr>
            <tr>
                <td>Contact </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $order->contact }}</p></td>
            </tr>
            <tr>
                <td>Order date </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $order->created_at->format('j F Y | H:i') }}</p></td>
            </tr>

            @if ($order->type_id == 1)
                <tr>
                    <td>Service title </td>
                    <td> : </td>
                    <td><p class="mb-0 ms-2"> {{ $order->title }}</p></td>
                </tr>
                @if ($order->typeService != null)
                <tr>
                    <td>Service type </td>
                    <td> : </td>
                    <td><p class="mb-0 ms-2">
                        @foreach($order->typeService as $value)
                         {{ $value }},
                        @endforeach
                        </p></td>
                </tr>
                @else
                <tr>
                    <td>Service type </td>
                    <td> : </td>
                    <td><p class="mb-0 ms-2"> {{ $order->type->name }}</p></td>
                </tr>
                @endif
            @else
                <tr>
                    <td>Service name </td>
                    <td> : </td>
                    <td><p class="mb-0 ms-2"> {{ $order->service->name }}</p></td>
                </tr>
                <tr>
                    <td>Service type </td>
                    <td> : </td>
                    <td><p class="mb-0 ms-2"> {{ $order->type->name }}</p></td>
                </tr>
            @endif

            <tr>
                <td>Price range </td>
                <td> : </td>
                <td><p class="mb-0 ms-2">
                    @if ($order->service->price_min == 0)
                        -
                    @else    
                        @currency($order->service->price_min)
                        @if ($order->service->price_max != null)    
                        - @currency($order->service->price_max)
                        @endif
                    @endif
                </p></td>
            </tr>
            <tr>
                <td>Price </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> @currency($order->price)</p></td>
            </tr>
            <tr>
                <td>Description </td>
                <td> : </td>
                <td><p class="mb-0 ms-2"> {{ $order->description }}</p></td>
            </tr>
            <tr>
                <td>Responsible </td>
                <td> : </td>
                <td>
                    @if ($order->team_id != 0)
                    <p class="mb-0 ms-2"> {{ $order->team->name }}</p>
                    @endif
                </td>
            </tr>
            <tr>
                <td>Status </td>
                <td> : </td>
                <td>
                @php  $cek = ''   @endphp
                @if ($order->confirmed == 0)                
                    <p class="mb-0 ms-2 text-danger"> Waiting</p>
                @else
                    @if ($order->clear == 0)
                        <p class="mb-0 ms-2 text-warning"> On progress</p>
                        @php  $cek = '1'   @endphp
                    @else
                        <p class="mb-0 ms-2 text-success"> Clear</p>
                    @endif
                @endif
                </td>
            </tr>
            @if($order->clear == 1)
                <tr>
                    <td>Clear date </td>
                    <td> : </td>
                    <td><p class="mb-0 ms-2"> {{ $order->updated_at->format('j F Y | H:i') }}</p></td>
                </tr>
            @else
                <tr>
                    <td>Update date </td>
                    <td> : </td>
                    <td><p class="mb-0 ms-2"> {{ $order->updated_at->format('j F Y | H:i') }}</p></td>
                </tr>
            @endif
        </table>
        <br>
        <a href="/admin/orders/" class="btn btn-secondary ms-2 mb-3"><span data-feather="arrow-left" class="mb-1"></span>Back</a>
        @if ($order->clear == 1)
            
        @else
        <a href="/admin/orders/{{ $order->id }}/edit" class="btn btn-warning ms-2 mb-3"><span data-feather="edit" class="mb-1"></span>Edit</a>
        <a href="/admin/orders/{{ $order->id }}/price" class="btn btn-dark ms-2 mb-3"><span data-feather="dollar-sign" class="mb-1"></span>Edit Price</a>
        @endif
        <a href="/admin/orders/{{ $order->id }}/print" target="_BLANK" class="btn btn-success ms-2 mb-3"><span data-feather="printer" class="mb-1"></span>Print</a>
        {{-- <a href="/admin/orders/{{ $order->id }}/print" target="_BLANK" class="btn btn-warning ms-2"><span data-feather="printer" class="mb-1"></span> Print PDF</a> --}}
        <form action="/admin/orders/{{ $order->id }}" method="post" class="d-inline mb-3">
            @method('delete')
            @csrf
            {{-- <button class="btn btn-danger ms-2" onclick="return confirm('Are you sure delete order for {{ $order->name }}? ')"><span data-feather="trash" class="mb-1"></span></button> --}}
        </form>
        <hr>
    </div>
</div>
@endsection
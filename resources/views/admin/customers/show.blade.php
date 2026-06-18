@extends('admin.layouts.main')

@section('container')
<div class="container mt-4">
    {{-- <p>{{ $customer->id }}</p> --}}
    <div class="col-lg-8">
        <h5>Customer Order Detail</h5>
        @php
            $stop = false;
            $there = false;
        @endphp
        @foreach ($orders as $order)
            @if ($order->customer_id == $customer->id)
            <table>
                @if ($stop == false)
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
                    @php
                        $stop = true;
                    @endphp
                @endif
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
                @if($cek == '3')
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
                @php
                    $there = true;
                @endphp
            </table>
            @else
                
            @endif
        @endforeach
        @if ($there == false)
            <p>Order has been deleted/canceled</p>
        @endif
        
        <br>
        <a href="/admin/customers" class="btn btn-secondary ms-2"><span data-feather="arrow-left" class="mb-1"></span>Back</a>
        {{-- <a href="/admin/teams/{{ $team->id }}/edit" class="btn btn-warning ms-2"><span data-feather="edit" class="mb-1"></span>Edit</a> --}}
        <hr>
    </div>
</div>
@endsection
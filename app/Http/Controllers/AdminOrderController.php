<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTimetable;
use App\Models\Type;
use App\Models\Service;
use App\Models\Team;
use App\Models\Cek;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.order.clients.index', [
            // 'articles'
            'orders' => Order::all(),
            'teams' => Team::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function show(Order $order)
    {
        return view('admin.order.clients.show', [
            // 'articles'
            'order' => $order
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function edit(Order $order)
    {
        return view('admin.order.clients.edit', [
            'order' => $order,
            'teams' => Team::all(),
            'services' => Service::where('type_id', $order->type_id)->get(),
            // 'type' => Type::where('id', $order->type_id)->get()->first(),
            // 'service' => Service::where('id', $order->service_id)->get()->first(),
            // 'team' => Team::where('id', $order->team_id)->get()->first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Order $order)
    {
        $validatedData = $request->validate([
            // 'service_id' => 'nullable',
            'title' => 'nullable',
            // 'price' => str_replace('.','',$request->price),
            'description'=> 'required',
            'team_id' => 'nullable'
        ]);

        Order::where('id', '=', $order->id)
                ->update($validatedData);

        return redirect('/admin/orders')->with('success', 'Order has been updated!');
    }

    public function price(Order $order)
    {
        return view('admin.order.clients.price', [
            'order' => $order,
            'teams' => Team::all(),
            'services' => Service::where('type_id', $order->type_id)->get(),
        ]);
    }
    public function print(Order $order)
    {
        $years = [];
        for ($year=2023; $year <= 2030; $year++) $years[$year] = $year;
        return view('admin.order.clients.note', [
            'years' => $years,
            'orders' => Order::all(),
            'timetable' => OrderTimetable::where('order_id','=',$order->id)->get(),
            'order' => $order,
            'teams' => Team::all(),
            'm' => request(['month']),
            'y' => request(['year']),
            'p' => Cek::where('name','=',request(['p']))->first(),
            'ordersf' => Order::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->get(),
            'vorder' => Order::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->first()
            // 'list' => 'filter'
        ]);
    }

    
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function destroy(Order $order)
    {
        OrderTimetable::where('order_id', '=', $order->id)->delete();

        Order::destroy($order->id);

        return redirect('/admin/orders')->with('success', 'Order has been deleted!');
    }
}

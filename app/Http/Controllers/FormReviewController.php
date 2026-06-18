<?php

namespace App\Http\Controllers;

use App\Models\order;
use App\Models\service;
use App\Models\type;
use App\Models\connect;
use App\Models\review;
use Illuminate\Http\Request;

class FormReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Order $order)
    {
        return view('review-form',[
            'title' => 'Order',
            'page' => 'Form',
            'dates' => false,
            'order' => $order,
            'types' => Type::first('id')->where('id', '!=', 1)->get(),
            // 'services' => Service::latest('id')->where('type_id', '=', $type->id)->get(),
            'service' => Service::latest('id')->where('id', '!=', 1)->get(),
            'channels' => Connect::where('type', '=', 'Channel')->get(),
            // 'selectError' => '',
            // 'form' => 'service'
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
        $validatedData = $request->validate([
            'order_id' => 'required',
            'service_id' => 'required',
            'type_id' => 'required',
            'rating'=> 'required',
            'message'=> 'nullable'
        ]);

        Review::create($validatedData);

        return redirect('/qna')->with('success', 'Success!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\order  $order
     * @return \Illuminate\Http\Response
     */
    public function show(order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\order  $order
     * @return \Illuminate\Http\Response
     */
    public function edit(order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\order  $order
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\order  $order
     * @return \Illuminate\Http\Response
     */
    public function destroy(order $order)
    {
        //
    }
}

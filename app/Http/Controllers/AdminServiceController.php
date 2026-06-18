<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Type;
use App\Models\Team;
use App\Models\Order;
// use App\Models\Service;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.services.index', [
            // 'articles'
            'services' => Service::latest('id')->get(),
            'types' => Type::latest('id')->where('id', '!=', '1')->get()
        ]);
    }

    // public function list(Type $type)
    // {
    //     //
    //     return view('admin.services.list', [
    //         // 'articles'
    //         'type' => $type,
    //         'services' => Service::where('type_id', $type)->get()
    //     ]);
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Type $type)
    {
        return view('admin.services.create',  [
            // 'services' => Service::all(),
            'types' => Type::all(),
            'typeSlug' => $type->slug,
            'type' => $type,
            'services' => Service::latest('id')->where('type_id', $type->id)->get()
        ]);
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
            'name' => 'required|max:255',
            'type_id' => 'required',
            'price_min'=> 'required',
            'price_max'=> 'nullable',
            'description'=> 'required'
        ]);

        $type = Type::where('id', '=', $request->type_id)->get()->first();
        // $typeSlug = $type->slug;Type::where('id', '=', 1)->get()->first(),
        // $typeSlug = array_pluck($type->get,'slug');
        $typeSlug = $type->slug;

        Service::create($validatedData);

        
        // return view('admin.services.index', [
        //     // 'articles'
        //     'services' => Service::all(),
        //     'types' => Type::all()
        // ]);
        // return redirect('/admin/services')->with('success', $typeSlug);
        // return redirect()->route('profile', [$user]);list/{{ $type->slug }}
        return redirect('/admin/services/list/'.$typeSlug)->with('success', 'New service has been added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */
    public function show(Service $service)
    {
        return view('admin.services.show', [
            'service' => $service
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */
    public function edit(Service $service)
    {
        return view('admin.services.edit', [
            'service' => $service,
            'type' => Type::where('id', $service->type_id)->get()->first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Service $service)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'type_id' => 'required',
            'price_min'=> 'required',
            'price_max'=> 'nullable',
            'description'=> 'required'
        ]);

        $type = Type::where('id', '=', $request->type_id)->get()->first();
        $typeSlug = $type->slug;

        Service::where('id', '=', $service->id)
                ->update($validatedData);

        return redirect('/admin/services/list/'.$typeSlug)->with('success', 'Service has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */
    public function destroy(Service $service)
    {
        $type = Type::where('id', '=', $service->type->id)->get()->first();
        $typeSlug = $type->slug;

        $orders = Order::where('service_id', $service->id)->get();
        // $clears = $orders::where('clear', 2)->get();


        // Service::destroy($service->id);

        // // foreach ($orders as $order) {
        //     Order::where('service_id', '=', $service->id)
        //     ->update($validatedData);
        // }
        if (count($orders) == 0) {
            Service::destroy($service->id);
            return redirect('/admin/services/list/'.$typeSlug)->with('success', 'Service has been deleted!');
        } else {
            foreach ($orders as $order) {
            $order->service_id = 2;
            // $order->type_id = 1;
            $order->save();
            }
            Service::destroy($service->id);
            return redirect('/admin/services/list/'.$typeSlug)->with('success', 'Service has been deleted!');
        }
        
        // Service::destroy($service->id);
        // return redirect('/admin/services/list/'.$typeSlug)->with('success', 'Service has been deleted!');
    }
}

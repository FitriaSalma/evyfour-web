<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Models\Type;
use App\Models\Connect;
use App\Models\Customer;
use App\Models\OrderTimetable;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Service $service)
    {
        return view('order-form',[
            'title' => 'Order',
            'page' => 'Form',
            'dates' => false,
            // 'type' => $type,
            'types' => Type::latest('id')->where('id', '!=', 1)->get(),
            // 'services' => Service::latest('id')->where('type_id', '=', $type->id)->get(),
            'service' => $service,
            'channels' => Connect::where('type', '=', 'Channel')->get(),
            'selectError' => '',
            'form' => 'service',
            'customers' => Customer::all(),
            'cus' => Customer::latest('id')->first(),
            'ord' => Order::latest('id')->first()
        ]);
    }
    public function other(Type $type)
    {
        return view('order-form',[
            'title' => 'Order',
            'page' => 'Form',
            'dates' => false,
            'type' => $type,
            'types' => Type::latest('id')->where('id', '!=', 1)->get(),
            // 'services' => Service::latest('id')->where('type_id', '=', $type->id)->get(),
            // 'service' => $service,
            'channels' => Connect::where('type', '=', 'Channel')->get(),
            'selectError' => '',
            'form' => 'other',
            'customers' => Customer::all(),
            'cus' => Customer::latest('id')->first(),
            'ord' => Order::latest('id')->first()

        ]);
    }
    public function store(Request $request)
    {
        
        // $customers = Customer::all();
        // if (count($customers) == 0) {
        //     $cuslast_id = 1;
        // } else {
        //     $cuslast = $customers->first();
        //     $cuslast_id = $cuslast->id;
        // }
        $cus = Order::where('contact', '=', $request->contact)->get();

        // if (count($cus) == 0) {
            Customer::create([
                'name' => $request->name,
                'contact' => $request->contact,
                'status' => $request->status,
            ]);
            // $customer_id = $cuslast_id;
        // }
            
        
        $validatedData = $request->validate([
            'type_id' => 'required',
            'service_id' => 'required',
            // 'team_id' => 'required',
            'name' => 'required|max:255',
            'contact' => 'integer|required',
            'typeService' => 'nullable|array',
            'title' => 'nullable',
            'price' => 'required',
            'description' => 'required',
            'customer_id' => 'required'
        ]);
    
        Order::create($validatedData);
        $id = $request->id;
        
        $validatedData = $request->validate([
            'order_id' => 'required',
            'price' => 'required',
        ]);
        OrderTimetable::create($validatedData);
        
        // OrderTimetable::create([
        //     'order_id' => $request->order_id,
        //     'price' => $request->price,
        //     'status' => 'Waiting',
        // ]);
        // Order::create([
        //     'type_id' => $request->type_id,
        //     'service_id' => $request->service_id,
        //     'name' => $request->name,
        //     'contact' => $request->contact,
        //     // 'price' => $request->price,
        //     'description'=> $request->description
        // ]);

        return redirect('/order')->with(['name' => $request->name]);
    }
}

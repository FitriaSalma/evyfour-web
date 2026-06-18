<?php

namespace App\Http\Controllers;

use App\Models\Sponsorship;
use App\Models\Connect;
use App\Models\Customer;
use Illuminate\Http\Request;

class SponsorshipController extends Controller
{
    public function index()
    {
        return view('sponsor-form',[
            'title' => 'Sponsor',
            'page' => 'Form',
            'dates' => false,
            'channels' => Connect::where('type', '=', 'Channel')->get(),
            // 'services' => Customer::all(),
            'customers' => Customer::all(),
            'cus' => Customer::latest('id')->first()
        ]);
    }
    public function store(Request $request)
    {
        Customer::create([
            'name' => $request->name,
            'contact' => $request->contact,
            'status' => $request->status,
        ]);
        
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'contact' => 'integer|required',
            'title' => 'required',
            'showtimes' => 'required',
            'price' => 'integer|required',
            'description' => 'required',
            'customer_id' => 'required'
        ]);


        Sponsorship::create($validatedData);
        // Sponsorship::create([
        //     'name' => $request->name,
        //     'contact' => $request->contact,
        //     'title' => $request->title,
        //     'showtimes' => $request->showtimes,
        //     // 'price' => $request->price,
        //     'description'=> $request->description
        // ]);

        return redirect('/order')->with(['name' => $request->name]);
    }
}

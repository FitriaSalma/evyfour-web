<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Team;
use App\Models\Cek;

use Illuminate\Http\Request;

class ReportOrderController extends Controller
{
    public function index(){
        $years = [];
        for ($year=2023; $year <= 2030; $year++) $years[$year] = $year;
        return view('admin.order.clients.report', [
            'years' => $years,
            'orders' => Order::all(),
            'teams' => Team::all(),
            'list' => 'all'
        ]);
    }
    public function print(){
        $years = [];
        for ($year=2023; $year <= 2030; $year++) $years[$year] = $year;
        return view('admin.order.clients.print', [
            'years' => $years,
            'orders' => Order::all(),
            'teams' => Team::all(),
            'm' => request(['month']),
            'y' => request(['year']),
            'p' => Cek::where('name','=',request(['p']))->first(),
            'ordersf' => Order::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->get(),
            'vorder' => Order::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->first()
            // 'list' => 'filter'
        ]);
    }
    public function filter()
    {
        $years = [];
        for ($year=2023; $year <= 2030; $year++) $years[$year] = $year;
        
        return view('admin.order.clients.report', [
            'years' => $years,
            'bulan' => request(['month']),
            'tahun' => request(['year']),
            'orders' => Order::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->get(),
            'vorder' => Order::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->first(),
            'teams' => Team::all(),
            'list' => 'filter'
        ]);

    }


}

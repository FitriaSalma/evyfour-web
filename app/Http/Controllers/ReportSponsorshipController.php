<?php

namespace App\Http\Controllers;

use App\Models\Sponsorship;
use App\Models\Team;
use App\Models\Order;
use App\Models\Cek;

use Illuminate\Http\Request;

class ReportSponsorshipController extends Controller
{
    public function index(){
        $years = [];
        for ($year=2023; $year <= 2030; $year++) $years[$year] = $year;
        return view('admin.order.sponsorships.report', [
            'years' => $years,
            'sponsorships' => Sponsorship::all(),
            'teams' => Team::all(),
            'list' => 'all'
        ]);
    }
    public function print(){
        $years = [];
        for ($year=2023; $year <= 2030; $year++) $years[$year] = $year;
        return view('admin.order.sponsorships.print', [
            'years' => $years,
            'sponsorships' => Sponsorship::all(),
            'teams' => Team::all(),
            'm' => request(['month']),
            'y' => request(['year']),
            'p' => Cek::where('name','=',request(['p']))->first(),
            'sponsorshipsf' => Sponsorship::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->get(),
            'vsponsor' => Sponsorship::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->first()
            // 'list' => 'filter'
        ]);
    }
    public function filter()
    {
        $years = [];
        for ($year=2023; $year <= 2030; $year++) $years[$year] = $year;
        
        return view('admin.order.sponsorships.report', [
            'years' => $years,
            'sponsorships' => Sponsorship::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->get(),
            'vsponsor' => Sponsorship::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->first(),
            'teams' => Team::all(),
            'list' => 'filter'
        ]);

    }
}

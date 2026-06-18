<?php

namespace App\Http\Controllers;

use App\Models\Sponsorship;
use App\Models\SponsorTimetable;
use App\Models\Team;
use App\Models\Cek;
use App\Models\Date;
use Illuminate\Http\Request;

class AdminSponsorshipController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.order.sponsorships.index', [
            // 'articles'
            'sponsorships' => Sponsorship::all(),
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
     * @param  \App\Models\Sponsorship  $sponsorship
     * @return \Illuminate\Http\Response
     */
    public function show(Sponsorship $sponsorship)
    {
        return view('admin.order.sponsorships.show', [
            // 'articles'
            'sponsorship' => $sponsorship
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Sponsorship  $sponsorship
     * @return \Illuminate\Http\Response
     */
    public function edit(Sponsorship $sponsorship)
    {
        return view('admin.order.sponsorships.edit', [
            // 'articles'
            'sponsorship' => $sponsorship,
            'teams' => Team::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Sponsorship  $sponsorship
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Sponsorship $sponsorship)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            // 'showtimes' => 'required|integer',
            // 'price' => 'required|integer',
            'description'=> 'required',
            'team_id' => 'nullable'
        ]);

        Sponsorship::where('id', '=', $sponsorship->id)
                ->update($validatedData);

        return redirect('/admin/sponsorships')->with('success', 'Sponsorship has been updated!');
    }

    // public function agenda(Sponsorship $sponsorship)
    // {
    //     return view('admin.order.sponsorships.agenda', [
    //         // 'articles'
    //         'timetable' => SponsorTimetable::where('sponsorship_id','=',$sponsorship->id)->get(),
    //         'sponsorship' => $sponsorship
    //     ]);
    // }

    // public function date(Sponsorship $sponsorship)
    // {
    //     return view('admin.order.sponsorships.date', [
    //         // 'articles'
    //         'sponsorship' => $sponsorship,
    //         'timetables' => SponsorTimetable::all(),
    //         'dates' => Date::all(),
    //         'teams' => Team::all()
    //     ]);
    // }
    public function print(Sponsorship $sponsorship)
    {
        $years = [];
        for ($year=2023; $year <= 2030; $year++) $years[$year] = $year;
        return view('admin.order.sponsorships.note', [
            'years' => $years,
            'sponsorships' => Sponsorship::all(),
            'sponsorship' => $sponsorship,
            'timetable' => SponsorTimetable::where('sponsorship_id','=',$sponsorship->id)->get(),
            'teams' => Team::all(),
            'm' => request(['month']),
            'y' => request(['year']),
            'p' => Cek::where('name','=',request(['p']))->first(),
            'sponsorshipsf' => Sponsorship::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->get(),
            'vsponsor' => Sponsorship::whereMonth('created_at','=',request(['month']))->whereYear('created_at','=',request(['year']))->first()
            // 'list' => 'filter'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Sponsorship  $sponsorship
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sponsorship $sponsorship)
    {
        Sponsorship::destroy($sponsorship->id);

        return redirect('/admin/sponsorships')->with('success', 'Sponsorship has been deleted!');
    }
}

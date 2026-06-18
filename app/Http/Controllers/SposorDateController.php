<?php

namespace App\Http\Controllers;

use App\Models\SponsorTimetable;
use Illuminate\Http\Request;
use App\Models\Sponsorship;
use App\Models\Team;
use App\Models\Cek;
use App\Models\Date;


class SposorDateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Sponsorship $sponsorship)
    {
        return view('admin.order.sponsorships.dates.index', [
            // 'articles'
            'timetable' => SponsorTimetable::where('sponsorship_id','=',$sponsorship->id)->get(),
            'sponsorship' => $sponsorship
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(SponsorTimetable $sponsortimetable, Sponsorship $sponsorship)
    {
        return view('admin.order.sponsorships.dates.create', [
            // 'articles'
            'sponsortimetable' => $sponsortimetable,
            'sponsorship' => $sponsorship,
            'timetables' => SponsorTimetable::all(),
            'dates' => Date::all(),
            'teams' => Team::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Sponsorship $sponsorship)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SponsorTimetable  $sponsorTimetable
     * @return \Illuminate\Http\Response
     */
    public function show(SponsorTimetable $sponsorTimetable)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SponsorTimetable  $sponsorTimetable
     * @return \Illuminate\Http\Response
     */
    public function edit(SponsorTimetable $sponsorTimetable, Sponsorship $sponsorship)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SponsorTimetable  $sponsorTimetable
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SponsorTimetable $sponsorTimetable, Sponsorship $sponsorship)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SponsorTimetable  $sponsorTimetable
     * @return \Illuminate\Http\Response
     */
    public function destroy(SponsorTimetable $sponsorTimetable)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Category;
use App\Models\Date;

use Illuminate\Http\Request;

class AdminDateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.dates.index', [
            // 'teams' => Team::all(),
            'dates' => Date::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.dates.create',  [
            'teams' => Team::all(),
            'categories' => Category::all(),
            'dates' => Date::all()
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
            'category_id' => 'required',
            'name' => 'required',
            'date' => 'required',
        ]);


        Date::create($validatedData);

        return redirect('/admin/dates')->with('success', 'New agenda has been added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Date $date)
    {
        return view('admin.dates.edit',  [
            'categories' => Category::all(),
            'date' => $date
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Date $date)
    {
        $validatedData = $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'date' => 'required',
        ]);

        Date::where('id', '=', $date->id)
        ->update($validatedData);

        return redirect('/admin/dates')->with('success', 'Agenda has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Date $date)
    {
        Date::destroy($date->id);

        return redirect('/admin/dates')->with('success', 'Agenda has been deleted!');
    }
}

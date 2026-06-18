<?php

namespace App\Http\Controllers;

use App\Models\Qna;

use Illuminate\Http\Request;

class AdminQnaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.qnas.index', [
            'qnas' => Qna::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.qnas.create', [
            'qnas' => Qna::all()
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
            'question' => 'required|max:255',
            'answer' => 'required|max:255'
        ]);


        Qna::create($validatedData);

        return redirect('/admin/qnas')->with('success', 'New question and answer has been added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Qna  $qna
     * @return \Illuminate\Http\Response
     */
    public function show(Qna $qna)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Qna  $qna
     * @return \Illuminate\Http\Response
     */
    public function edit(Qna $qna)
    {
        return view('admin.qnas.edit',  [
            'qna' => $qna
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Qna  $qna
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Qna $qna)
    {
        $validatedData = $request->validate([
            'question' => 'required|max:255',
            'answer' => 'required|max:255'
        ]);

        Qna::where('id', '=', $qna->id)
        ->update($validatedData);

        return redirect('/admin/qnas')->with('success', 'Question&answer has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Qna  $qna
     * @return \Illuminate\Http\Response
     */
    public function destroy(Qna $qna)
    {
        Qna::destroy($qna->id);

        return redirect('/admin/qnas')->with('success', 'Question&answer has been deleted!');
    }
}

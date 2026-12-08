<?php

namespace App\Http\Controllers;

use App\Models\Catagory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Session;

class CatagoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $catagories = Catagory::orderBy('catagory')->get();

        return view('catagories.index', compact('catagories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('catagories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'catagory' => ['required', 'max:50', 'unique:catagories,catagory'],
        ]);

        $catagory = new \App\Models\Catagory;
        $catagory->catagory = $request->catagory;
        $catagory->save();

        Session::flash('success', 'A new catagory has been created');

        return redirect()
            ->route('catagories.index')
            ->with('success', 'A new catagory has been created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Catagory $catagory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Catagory $catagory)
    {
        return view('catagories.edit')->with('catagory', $catagory);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Catagory $catagory)
    {
        $validated = $request->validate([
            'catagory' => [
                'required',
                'max:50',
                Rule::unique('catagories', 'catagory')->ignore($catagory->id),
            ],
        ]);

        $catagory->update($validated);

        return redirect()
        ->route('catagories.index')
        ->with('success', 'The catagory has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Catagory $catagory)
    {
        //
    }
}

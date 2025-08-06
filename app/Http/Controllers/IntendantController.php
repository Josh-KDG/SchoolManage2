<?php

namespace App\Http\Controllers;

use App\Models\Intendant;
use Illuminate\Http\Request;
use App\Http\Requests\StoreIntendantRequest;

class IntendantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $intendant = Intendant::create($request->validate());
        return response()->json(['message'=>'Intendant succefuly created', 'Intendant'=>$intendant]);
    
    }

    /**
     * Display the specified resource.
     */
    public function show(Intendant $intendant)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Intendant $intendant)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Intendant $intendant)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Intendant $intendant)
    {
        //
    }
}

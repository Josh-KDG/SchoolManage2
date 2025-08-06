<?php

namespace App\Http\Controllers;

use App\Models\YearId;
use Illuminate\Http\Request;
use App\Http\Requests\StoreYearIdRequest;
class YearIdController extends Controller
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
    public function store(StoreYearIdRequest $request)
    {
        $yearId = YearId::create($request->validate());
        return response()->json(['message'=>'Year Id is succefuly', 'YeardId'=>$yearId]);
    }

    /**
     * Display the specified resource.
     */
    public function show(YearId $yearId)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(YearId $yearId)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, YearId $yearId)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(YearId $yearId)
    {
        //
    }
}

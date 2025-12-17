<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRekvizitRequest;
use App\Http\Requests\UpdateRekvizitRequest;
use App\Models\Rekvizit;

class RekvizitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Rekvizit::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRekvizitRequest $request)
    {
        return Rekvizit::create($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(Rekvizit $rekvizit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRekvizitRequest $request, Rekvizit $rekvizit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rekvizit $rekvizit)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Traits\CreateUserPlace;
use App\Http\Requests\GeocodeRequest;

class GeocodeController extends Controller
{
    use CreateUserPlace; 

    public function __invoke(Request $request)
    {
        return $request->get('place');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

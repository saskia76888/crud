<?php

namespace App\Http\Controllers;

use App\Models\gurus;
use Illuminate\Http\Request;

class guruController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $nama ='bu filly';
        $mengajar ='indonesia';
        return view(view: 'guru/index',data: ['nama'=>$nama,'mengajar'=>$mengajar]);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(gurus $gurus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(gurus $gurus)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, gurus $gurus)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(gurus $gurus)
    {
        //
    }
}

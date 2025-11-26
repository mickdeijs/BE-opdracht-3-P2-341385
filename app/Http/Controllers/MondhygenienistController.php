<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MondhygenienistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('mondhygenienist.index', [
            'title' => 'Mondhygenienist homepage',
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}

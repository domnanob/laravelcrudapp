<?php

namespace App\Http\Controllers;

use App\Models\Play;
use Illuminate\Http\Request;

class PlayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view('plays.index', [
            'plays' => Play::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('plays.create', [
            'players' => \App\Models\Player::all()
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'player_id' => 'required|exists:players,id',
            'kills' => 'required|integer|min:0',
            'deaths' => 'required|integer|min:0',
            'assists' => 'required|integer|min:0',
        ]);

        Play::create($request->all());
        return redirect()->route('plays.index');}

    /**
     * Display the specified resource.
     */
    public function show(Play $play)
    {
        //
        return view('plays.show', compact('play'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Play $play)
    {
        //
        return view('plays.edit', compact('play'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Play $play)
    {
        //
        $request->validate([
            'player_id' => 'required|exists:players,id',
            'kills' => 'required|integer|min:0',
            'deaths' => 'required|integer|min:0',
            'assists' => 'required|integer|min:0',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Play $play)
    {
        //
        $play->delete();
        return redirect()->route('plays.index');
    }
}

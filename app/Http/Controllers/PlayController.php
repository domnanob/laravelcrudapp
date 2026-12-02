<?php

namespace App\Http\Controllers;

use App\Models\Play;
use App\Models\Player;
use Illuminate\Http\Request;

class PlayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('plays.index', [
            'plays' => Play::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('plays.create', [
            'players' => \App\Models\Player::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'player_id' => 'required|exists:players,id',
            'kills' => 'required|integer',
            'deaths' => 'required|integer',
            'assists' => 'required|integer',
        ]);

        Play::create($request->all());
        return redirect()->route('plays.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Play $play, Player $player)
    {
        return view('plays.show', [
            'play' => $play,
            'player' => $player
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Play $play)
    {
        return view('plays.update', [
            'play' => $play,
            'players' => \App\Models\Player::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Play $play)
    {
        $request->validate([
            'player_id' => 'required|exists:players,id',
            'kills' => 'required|integer',
            'deaths' => 'required|integer',
            'assists' => 'required|integer',
        ]);

        $play->update($request->all());
        return redirect()->route('plays.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Play $play)
    {
        $play->delete();
        return redirect()->route('plays.index');
    }
}

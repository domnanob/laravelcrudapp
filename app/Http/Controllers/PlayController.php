<?php

namespace App\Http\Controllers;

use App\Models\Play;
use Illuminate\Http\Request;
use function PHPUnit\Framework\returnArgument;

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
    public function indexapi()
    {
        return response()->json(Play::all());
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('plays.create');
    }
    public function createapi()
    {
        return response()->json();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'player_id' => 'required',
            'kills' => 'required|integer|min:0',
            'deaths' => 'required|integer|min:0',
            'assists' => 'required|integer|min:0',
        ]);

        Play::create($request->all());
        return redirect()->route('plays.index');
    }

    public function storeapi(Request $request)
    {
        $request->validate([
            'player_id' => 'required',
            'kills' => 'required|integer|min:0',
            'deaths' => 'required|integer|min:0',
            'assists' => 'required|integer|min:0',
        ]);

        $play = Play::create($request->all());
        return response()->json($play, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Play $play)
    {
        return view('plays.show', compact('play'));
    }

    public function showapi(Play $play)
    {
        return response()->json($play);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Play $play)
    {
        return view('plays.update', compact('play'));
    }

    public function editapi(Play $play)
    {
        return response()->json($play);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Play $play)
    {
        $request->validate([
            'player_id' => 'required',
            'kills' => 'required|integer|min:0',
            'deaths' => 'required|integer|min:0',
            'assists' => 'required|integer|min:0',
        ]);

        $play->update($request->all());
        return redirect()->route('plays.index');
    }

    public function updateapi(Request $request, Play $play)
    {
        $request->validate([
            'player_id' => 'required',
            'kills' => 'required|integer|min:0',
            'deaths' => 'required|integer|min:0',
            'assists' => 'required|integer|min:0',
        ]);

        $play->update($request->all());
        return response()->json($play);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Play $play)
    {
        $play->delete();
        return redirect()->route('plays.index');    
    }
    public function destroyapi(Play $play)
    {
        $play->delete();
        return response()->json(null, 204);
    }
}

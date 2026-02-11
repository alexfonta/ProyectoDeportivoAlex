<?php

/**
 * @author Alex Fonta
 * @version 1.0
 */

namespace App\Http\Controllers;

use App\Http\Requests\PlayerRequest;
use App\Models\Player;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    public function index()
    {
        $players = Player::where('visible', true)->get();
        return view('players.index', compact('players'));
    }

    public function create()
    {
        $players = Player::get();
        return view('players.create', compact('players'));
    }

    public function store(PlayerRequest $request)
    {
        $player = new Player();
        $player->name = $request->name;
        $player->twitter = $request->twitter;
        $player->instagram = $request->instagram;
        $player->twitch = $request->twitch;
        $player->age = $request->age;
        $player->role = $request->role;
        $player->visible = $request->boolean('visible');

        if ($request->hasFile('photo')) {
            $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
            $player->photo = $request->file('photo')->storeAs('players', $filename, 'public');
        }

        $player->save();
        return redirect()->route('players.index')->with('success', 'Jugador creado correctamente.');
    }

    public function show(Player $player)
    {
        return view('players.show', compact('player'));
    }

    public function edit(Player $player)
    {
        return view('players.edit', compact('player'));
    }

    public function update(PlayerRequest $request, Player $player)
    {
        $player->name = $request->name;
        $player->twitter = $request->twitter;
        $player->instagram = $request->instagram;
        $player->twitch = $request->twitch;
        $player->age = $request->age;
        $player->role = $request->role;
        $player->visible = $request->boolean('visible');

        if ($request->hasFile('photo')) {
            $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
            $player->photo = $request->file('photo')->storeAs('players', $filename, 'public');
        }

        $player->save();
        return redirect()->route('players.show', $player);
    }

    public function destroy(Player $player)
    {
    }

}

<?php

/**
 * @author Alex Fonta
 * @version 1.0
 */

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('visible', true)->with('likes')->get();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        $event = Event::get();
        return view('events.create' , compact('event'));
    }

    public function store(EventRequest $request)
    {
        $event = new Event();
        $event->name = $request->input('name');
        $event->description = $request->input('description');
        $event->location = $request->input('location');
        $event->map = $request->input('map');
        $event->date = $request->input('date');
        $event->hour = $request->input('hour');
        $event->type = $request->input('type');
        $event->tags = $request->input('tags');
        $event->visible = $request->has('visible');

        $event->save();

        return redirect()->route('events.show', $event);
    }

    public function show(Event $event)
    {
        if (!$event->visible) {
            abort(404);
        }

        $event->load('likes', 'players');
        return view ('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('events.edit' , compact('event'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $event->name = $request->input('name');
        $event->description = $request->input('description');
        $event->location = $request->input('location');
        $event->map = $request->input('map');
        $event->date = $request->input('date');
        $event->hour = $request->input('hour');
        $event->type = $request->input('type');
        $event->tags = $request->input('tags');
        $event->visible = $request->has('visible');

        $event->save();

        return redirect()->route('events.show', $event);
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Evento eliminado correctamente.');
    }

    public function like(Event $event)
    {
        $event->likes()->toggle(Auth::user()->id);
        return redirect()->back();
    }

    public function unlike(Event $event)
    {
        $event->likes()->toggle(Auth::user()->id);
        return redirect()->back();
    }
}

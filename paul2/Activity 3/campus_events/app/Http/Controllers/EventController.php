<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the events.
     * Includes Search functionality.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');

        $events = Event::when($search, function($query) use ($search) {
            $query->where('event_name', 'like', "%$search%")
                  ->orWhere('category', 'like', "%$search%")
                  ->orWhere('venue', 'like', "%$search%");
        })->latest()->paginate(5);

        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a newly created event in database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'event_name'      => 'required|string|max:255',
            'category'        => 'required|string|max:255',
            'venue'           => 'required|string|max:255',
            'event_date'      => 'required|date',
            'event_time'      => 'required',
            'available_slots' => 'required|integer|min:1',
            'description'     => 'required|string',
        ]);

        Event::create($request->all());

        return redirect()->route('events.index')
                         ->with('success', 'Event created successfully!');
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    /**
     * Update the specified event in database.
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'event_name'      => 'required|string|max:255',
            'category'        => 'required|string|max:255',
            'venue'           => 'required|string|max:255',
            'event_date'      => 'required|date',
            'event_time'      => 'required',
            'available_slots' => 'required|integer|min:1',
            'description'     => 'required|string',
        ]);

        $event->update($request->all());

        return redirect()->route('events.index')
                         ->with('success', 'Event updated successfully!');
    }

    /**
     * Remove the specified event from database.
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')
                         ->with('success', 'Event deleted successfully!');
    }
}
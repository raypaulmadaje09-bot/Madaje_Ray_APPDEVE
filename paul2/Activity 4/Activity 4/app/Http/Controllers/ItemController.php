<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // Display all events with search and pagination
    public function index(Request $request)
    {
        $search = $request->query('search');
        
        $query = Item::query();

        if ($search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('organizer', 'like', "%{$search}%");
        }

        $items = $query->orderBy('event_date', 'asc')->paginate(5);

        return view('items.index', compact('items', 'search'));
    }

    // Show form to create new event
    public function create()
    {
        return view('items.create');
    }

    // Store new event with validation and image upload
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'location'=>'required|string|max:255',
            'event_date'=>'required|date',
            'organizer'=>'required|string|max:255',
            'description'=>'nullable|string',
            'image'=>'nullable|image|mimes:jpg,png,jpeg,gif|max:2048'
        ]);

        $data = $request->all();

        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['image'] = 'images/'.$filename;
        }

        Item::create($data);

        return redirect()->route('items.index')->with('success','Event added!');
    }

    // Show single event
    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    // Show edit form
    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    // Update event with validation and optional image upload
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'location'=>'required|string|max:255',
            'event_date'=>'required|date',
            'organizer'=>'required|string|max:255',
            'description'=>'nullable|string',
            'image'=>'nullable|image|mimes:jpg,png,jpeg,gif|max:2048'
        ]);

        $data = $request->all();

        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['image'] = 'images/'.$filename;
        }

        $item->update($data);

        return redirect()->route('items.index')->with('success','Event updated!');
    }

    // Delete event
    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success','Event deleted!');
    }
}
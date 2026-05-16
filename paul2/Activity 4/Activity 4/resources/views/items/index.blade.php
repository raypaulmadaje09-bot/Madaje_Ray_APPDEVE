@extends('layout')

@section('content')
<h2>Upcoming Campus Events</h2>

<a href="{{ route('items.create') }}"><button>Add New Event</button></a>
<br><br>

@if(session('success')) <p style="color:green">{{ session('success') }}</p> @endif

<form method="GET" action="{{ route('items.index') }}">
    <input type="text" name="search" placeholder="Search by title, location, organizer..." value="{{ $search }}">
    <button type="submit">Search</button>
</form>
<br>

@if($items->count() > 0)
    @foreach($items as $item)
        <div class="card">
            <h3>{{ $item->title }}</h3>
            <p><b>Location:</b> {{ $item->location }}</p>
            <p><b>Date:</b> {{ $item->event_date }}</p>
            <a href="{{ route('items.show', $item->id) }}">View Details</a> |
            <a href="{{ route('items.edit', $item->id) }}">Edit</a> |
            <form action="{{ route('items.destroy', $item->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this event?')">Delete</button>
            </form>
        </div>
    @endforeach

    {{ $items->withQueryString()->links() }} <!-- pagination links -->
@else
    <p>No events found.</p>
@endif
@endsection
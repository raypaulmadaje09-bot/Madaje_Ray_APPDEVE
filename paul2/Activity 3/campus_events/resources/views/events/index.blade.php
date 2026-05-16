<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Event Scheduler</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #2c3e50;
            text-align: center;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-primary { background-color: #3498db; color: white; }
        .btn-success { background-color: #2ecc71; color: white; }
        .btn-warning { background-color: #f39c12; color: white; }
        .btn-danger  { background-color: #e74c3c; color: white; }
        .btn-info    { background-color: #1abc9c; color: white; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f5f5f5; }
        .alert {
            padding: 10px;
            background-color: #2ecc71;
            color: white;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .search-bar input {
            padding: 8px;
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>🎓 Campus Event Scheduler System</h1>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <!-- Search Bar -->
    <form method="GET" action="{{ route('events.index') }}">
        <div class="search-bar">
            <input type="text" name="search"
                   placeholder="Search events..."
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="{{ route('events.index') }}" class="btn btn-warning">Clear</a>
        </div>
    </form>

    <a href="{{ route('events.create') }}" class="btn btn-success">
        + Add New Event
    </a>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Event Name</th>
                <th>Category</th>
                <th>Venue</th>
                <th>Date</th>
                <th>Time</th>
                <th>Slots</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $event->event_name }}</td>
                <td>{{ $event->category }}</td>
                <td>{{ $event->venue }}</td>
                <td>{{ $event->event_date }}</td>
                <td>{{ $event->event_time }}</td>
                <td>{{ $event->available_slots }}</td>
                <td>
                    <a href="{{ route('events.show', $event->id) }}"
                       class="btn btn-info">View</a>
                    <a href="{{ route('events.edit', $event->id) }}"
                       class="btn btn-warning">Edit</a>
                    <form action="{{ route('events.destroy', $event->id) }}"
                          method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Delete this event?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;">
                    No events found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div style="margin-top:15px;">
        {{ $events->links() }}
    </div>
</div>
</body>
</html>
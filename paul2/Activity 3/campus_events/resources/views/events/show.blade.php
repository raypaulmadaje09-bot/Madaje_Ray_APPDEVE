<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #2c3e50; }
        .detail-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            width: 180px;
            color: #2c3e50;
        }
        .detail-value { color: #555; }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            margin-top: 20px;
            display: inline-block;
        }
        .btn-warning { background-color: #f39c12; color: white; }
        .btn-secondary { background-color: #95a5a6; color: white; }
    </style>
</head>
<body>
<div class="container">
    <h1>📋 Event Details</h1>

    <div class="detail-row">
        <div class="detail-label">Event Name:</div>
        <div class="detail-value">{{ $event->event_name }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Category:</div>
        <div class="detail-value">{{ $event->category }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Venue:</div>
        <div class="detail-value">{{ $event->venue }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Event Date:</div>
        <div class="detail-value">{{ $event->event_date }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Event Time:</div>
        <div class="detail-value">{{ $event->event_time }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Available Slots:</div>
        <div class="detail-value">{{ $event->available_slots }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Description:</div>
        <div class="detail-value">{{ $event->description }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Created At:</div>
        <div class="detail-value">{{ $event->created_at->format('M d, Y h:i A') }}</div>
    </div>

    <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning">
        Edit Event
    </a>
    <a href="{{ route('events.index') }}" class="btn btn-secondary">
        Back to List
    </a>
</div>
</body>
</html>
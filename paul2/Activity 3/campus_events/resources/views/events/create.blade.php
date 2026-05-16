<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Event</title>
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
        .form-group { margin-bottom: 15px; }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #2c3e50;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-success { background-color: #2ecc71; color: white; }
        .btn-secondary { background-color: #95a5a6; color: white; }
        .error { color: red; font-size: 12px; margin-top: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h1>➕ Create New Event</h1>

    <form action="{{ route('events.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Event Name</label>
            <input type="text" name="event_name"
                   value="{{ old('event_name') }}"
                   placeholder="Enter event name">
            @error('event_name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category">
                <option value="">-- Select Category --</option>
                <option value="Academic"
                    {{ old('category') == 'Academic' ? 'selected' : '' }}>
                    Academic
                </option>
                <option value="Sports"
                    {{ old('category') == 'Sports' ? 'selected' : '' }}>
                    Sports
                </option>
                <option value="Cultural"
                    {{ old('category') == 'Cultural' ? 'selected' : '' }}>
                    Cultural
                </option>
                <option value="Social"
                    {{ old('category') == 'Social' ? 'selected' : '' }}>
                    Social
                </option>
            </select>
            @error('category')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Venue</label>
            <input type="text" name="venue"
                   value="{{ old('venue') }}"
                   placeholder="Enter venue">
            @error('venue')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Event Date</label>
            <input type="date" name="event_date"
                   value="{{ old('event_date') }}">
            @error('event_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Event Time</label>
            <input type="time" name="event_time"
                   value="{{ old('event_time') }}">
            @error('event_time')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Available Slots</label>
            <input type="number" name="available_slots"
                   value="{{ old('available_slots') }}"
                   placeholder="Enter number of slots" min="1">
            @error('available_slots')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"
                      placeholder="Enter event description">
                {{ old('description') }}
            </textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Save Event</button>
        <a href="{{ route('events.index') }}" class="btn btn-secondary">
            Cancel
        </a>
    </form>
</div>
</body>
</html>
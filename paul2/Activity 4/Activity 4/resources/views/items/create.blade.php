@extends('layout')

@section('content')
<h2>Submit New Campus Event</h2>

@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

@if ($errors->any())
    <div class="error">
        <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ url('/form') }}" enctype="multipart/form-data">
    @csrf

    <p>
        Name:
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        Email:
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        Age:
        <input type="number" name="age" value="{{ old('age') }}">
        @error('age') <span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        Event Type:
        <select name="event_type">
            <option value="">-- Select Event Type --</option>
            <option value="Seminar" {{ old('event_type') == 'Seminar' ? 'selected' : '' }}>Seminar</option>
            <option value="Workshop" {{ old('event_type') == 'Workshop' ? 'selected' : '' }}>Workshop</option>
            <option value="Sports" {{ old('event_type') == 'Sports' ? 'selected' : '' }}>Sports</option>
        </select>
        @error('event_type') <span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        Message:
        <textarea name="message" rows="4">{{ old('message') }}</textarea>
        @error('message') <span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        Event Image:
        <input type="file" name="image">
        @error('image') <span class="error">{{ $message }}</span> @enderror
    </p>

    <button type="submit">Submit Event</button>
</form>
@endsection
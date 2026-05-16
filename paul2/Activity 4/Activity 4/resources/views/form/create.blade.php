@extends('layout')

@section('content')
<div class="card shadow p-4">
    <h2 class="mb-3">Submit New Campus Event</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Display Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('form.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" value="{{ old('age') }}">
            @error('age') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Event Type</label>
            <select name="event_type" class="form-select">
                <option value="">-- Select Event Type --</option>
                <option value="Seminar" {{ old('event_type')=='Seminar'?'selected':'' }}>Seminar</option>
                <option value="Workshop" {{ old('event_type')=='Workshop'?'selected':'' }}>Workshop</option>
                <option value="Sports" {{ old('event_type')=='Sports'?'selected':'' }}>Sports</option>
            </select>
            @error('event_type') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="4">{{ old('message') }}</textarea>
            @error('message') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-success">Submit Event</button>
    </form>
</div>
@endsection
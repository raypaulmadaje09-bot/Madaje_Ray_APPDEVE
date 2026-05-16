@extends('layout')

@section('content')
<h2>Edit Event</h2>

@if ($errors->any())
<div style="color:red">
    <ul>
    @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
    @endforeach
    </ul>
</div>
@endif

<form action="{{ route('items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <p>Title: <input type="text" name="title" value="{{ $item->title }}"></p>
    <p>Location: <input type="text" name="location" value="{{ $item->location }}"></p>
    <p>Date: <input type="date" name="event_date" value="{{ $item->event_date }}"></p>
    <p>Organizer: <input type="text" name="organizer" value="{{ $item->organizer }}"></p>
    <p>Description: <textarea name="description">{{ $item->description }}</textarea></p>
    <p>Image: <input type="file" name="image"></p>
    @if($item->image) <img src="{{ asset($item->image) }}" width="100"> @endif
    <button type="submit">Update Event</button>
</form>

<a href="{{ route('items.index') }}"><button>⬅ Back</button></a>
@endsection
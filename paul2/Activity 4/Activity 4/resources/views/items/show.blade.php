@extends('layout')

@section('content')
<h2>{{ $item->title }}</h2>
<div class="card">
<p><b>Location:</b> {{ $item->location }}</p>
<p><b>Date:</b> {{ $item->event_date }}</p>
<p><b>Organizer:</b> {{ $item->organizer }}</p>
<p>{{ $item->description }}</p>
@if($item->image)<img src="{{ asset($item->image) }}" width="200">@endif
<br>
<a href="{{ route('items.index') }}"><button>⬅ Back</button></a>
</div>
@endsection
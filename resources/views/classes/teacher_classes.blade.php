@extends('layouts.app')

@section('content')
    <h2>Your Classes</h2>
    <ul>
        @foreach($classes as $class)
            <li>{{ $class->name }}</li>
        @endforeach
    </ul>
@endsection
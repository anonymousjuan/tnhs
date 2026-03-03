@extends('layouts.app')
@section('content')
<h3>My Classes</h3>
<a href="{{ route('classes.create') }}" class="btn btn-success mb-3">Add New Class</a>

<table class="table table-bordered">
<tr>
<th>Grade Level</th>
<th>Section</th>
</tr>

@foreach($classes as $class)
<tr>
<td>{{ $class->grade_level }}</td>
<td>{{ $class->section }}</td>
</tr>
@endforeach
</table>
@endsection
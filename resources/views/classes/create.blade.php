@extends('layouts.app')
@section('content')
<h3>Create Class</h3>

<form action="{{ route('classes.store') }}" method="POST">
@csrf
<div class="mb-3">
<label>Grade Level</label>
<input type="text" name="grade_level" class="form-control" required>
</div>

<div class="mb-3">
<label>Section</label>
<input type="text" name="section" class="form-control" required>
</div>

<button class="btn btn-primary">Save Class</button>
</form>
@endsection
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Parents List</h2>

    @if(session('success'))
        <div style="color: green; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Add Parent Form --}}
    <form action="{{ route('parents.store') }}" method="POST">
        @csrf

        <div>
            <label>Father Name:</label>
            <input type="text" name="father_name" required>
        </div>

        <div>
            <label>Mother Name:</label>
            <input type="text" name="mother_name" required>
        </div>

        <div>
            <label>Contact Number:</label>
            <input type="text" name="contact_number" maxlength="11" required
                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
        </div>

        <div>
            <label>Email:</label>
            <input type="email" name="email">
        </div>

        <br>
        <button type="submit">Add Parent</button>
    </form>

    <hr>

    {{-- Parents Table --}}
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Father Name</th>
            <th>Mother Name</th>
            <th>Contact Number</th>
            <th>Email</th>
            <th>Action</th>
        </tr>

        @foreach($parents as $parent)
        <tr>
            <td>{{ $parent->id }}</td>
            <td>{{ $parent->father_name }}</td>
            <td>{{ $parent->mother_name }}</td>
            <td>{{ $parent->contact_number }}</td>
            <td>{{ $parent->email }}</td>
            <td>
                <form action="{{ route('parents.destroy', $parent->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this parent?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
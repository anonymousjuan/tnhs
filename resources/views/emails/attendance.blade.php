<h2>Attendance</h2>

<p>Dear Parent,</p>

<p>
Your child <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
has been marked as <strong>{{ strtoupper($status) }}</strong> today.
</p>

<p>Date: {{ now()->format('F d, Y') }}</p>

<p>Thank you.</p>
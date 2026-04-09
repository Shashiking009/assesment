@extends('layouts.app')
@section('content')
<h3>Student Attempts</h3>
<table class="table table-bordered bg-white"><tr><th>ID</th><th>Exam</th><th>Student</th><th>Status</th><th>Started</th><th>Submitted</th></tr>
@foreach($attempts as $a)
<tr><td>{{ $a->id }}</td><td>{{ $a->exam_id }}</td><td>{{ $a->student_id }}</td><td>{{ $a->status }}</td><td>{{ $a->started_at }}</td><td>{{ $a->submitted_at }}</td></tr>
@endforeach
</table>
@endsection

@extends('layouts.app')
@section('content')
<h3>Available Exams</h3>
<table class="table table-bordered bg-white">
<tr><th>Title</th><th>Questions</th><th>Duration</th><th>Action</th></tr>
@foreach($exams as $exam)
<tr><td>{{ $exam->title }}</td><td>{{ $exam->questions_count }}</td><td>{{ $exam->duration_minutes }} mins</td><td><a class="btn btn-sm btn-primary" href="{{ route('student.exam.show', $exam) }}">Start</a></td></tr>
@endforeach
</table>
@endsection

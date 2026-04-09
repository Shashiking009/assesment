@extends('layouts.app')
@section('content')
<h3>Monitor Exams</h3>
<table class="table bg-white"><tr><th>Title</th><th>Questions</th><th>Attempts</th><th>Window</th></tr>
@foreach($exams as $exam)
<tr><td>{{ $exam->title }}</td><td>{{ $exam->questions_count }}</td><td>{{ $exam->attempts_count }}</td><td>{{ $exam->starts_at }} - {{ $exam->ends_at }}</td></tr>
@endforeach
</table>
@endsection

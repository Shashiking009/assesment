@extends('layouts.app')
@section('content')
<h3>Published Results</h3>
<table class="table table-striped bg-white">
<tr><th>Exam</th><th>Score</th><th>Percentage</th><th>Published At</th></tr>
@foreach($results as $result)
<tr><td>{{ $result->exam_title }}</td><td>{{ $result->obtained_marks }}/{{ $result->total_marks }}</td><td>{{ $result->percentage }}%</td><td>{{ $result->published_at }}</td></tr>
@endforeach
</table>
@endsection

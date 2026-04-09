@extends('layouts.app')
@section('content')
<h3>Results Management</h3>
<form class="row g-2 mb-3">
<div class="col-2"><input name="min_percentage" class="form-control" value="{{ $min }}" placeholder="Min %"></div>
<div class="col-2"><input name="max_percentage" class="form-control" value="{{ $max }}" placeholder="Max %"></div>
<div class="col-2"><button class="btn btn-outline-primary">Filter</button></div>
</form>
<div class="mb-3">
@foreach($exams as $exam)
<form method="POST" action="{{ route('faculty.results.publish',$exam) }}" class="d-inline">@csrf<button class="btn btn-success btn-sm">Publish {{ $exam->title }}</button></form>
<form method="POST" action="{{ route('faculty.results.unpublish',$exam) }}" class="d-inline">@csrf<button class="btn btn-warning btn-sm">Unpublish</button></form>
@endforeach
</div>
<table class="table table-striped bg-white"><tr><th>Student ID</th><th>Exam</th><th>%</th><th>Published</th></tr>
@foreach($results as $result)
<tr><td>{{ $result->student_id }}</td><td>{{ $result->exam_title }}</td><td>{{ $result->percentage }}</td><td>{{ $result->published_at }}</td></tr>
@endforeach
</table>
@endsection

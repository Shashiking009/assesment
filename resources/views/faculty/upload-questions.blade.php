@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('faculty.exams.upload.store') }}" enctype="multipart/form-data" class="card card-body">
@csrf
<h4>Upload Questions (.xlsx)</h4>
<div class="row g-2">
<div class="col-4"><select name="exam_id" class="form-select">@foreach($exams as $exam)<option value="{{ $exam->id }}">{{ $exam->title }}</option>@endforeach</select></div>
<div class="col-4"><input type="file" name="xlsx_file" class="form-control" required></div>
</div>
<p class="text-muted mt-2">Required columns: Question, Option A, Option B, Option C, Option D, Correct Answer</p>
<button class="btn btn-primary mt-2">Upload</button>
</form>
@endsection

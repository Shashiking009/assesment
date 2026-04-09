@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('faculty.exams.store') }}" class="card card-body">
@csrf
<h4>Create Exam</h4>
<div class="row g-2"><div class="col-4"><input name="title" class="form-control" placeholder="Title"></div>
<div class="col-2"><input name="duration_minutes" type="number" class="form-control" placeholder="Minutes"></div>
<div class="col-3"><input name="starts_at" type="datetime-local" class="form-control"></div>
<div class="col-3"><input name="ends_at" type="datetime-local" class="form-control"></div></div>
<textarea name="description" class="form-control mt-2" placeholder="Description"></textarea>
<button class="btn btn-primary mt-2">Create</button>
</form>
@endsection

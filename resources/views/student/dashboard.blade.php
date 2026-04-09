@extends('layouts.app')
@section('content')
<h3>Student Dashboard</h3>
<div class="row">
  <div class="col-md-6"><div class="card card-body"><h5>Upcoming Exams</h5><ul>@foreach($upcomingExams as $exam)<li>{{ $exam->title }} - {{ $exam->starts_at }}</li>@endforeach</ul></div></div>
  <div class="col-md-6"><div class="card card-body"><h5>Published Results</h5><div class="display-6">{{ $publishedResults }}</div></div></div>
</div>
@endsection

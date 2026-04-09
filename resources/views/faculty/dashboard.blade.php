@extends('layouts.app')
@section('content')
<h3>Faculty Dashboard</h3>
<div class="row"><div class="col-4"><div class="card card-body">Exams: {{ $examCount }}</div></div><div class="col-4"><div class="card card-body">Active Attempts: {{ $activeAttempts }}</div></div></div>
@endsection

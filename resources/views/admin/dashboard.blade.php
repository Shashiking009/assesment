@extends('layouts.app')
@section('content')
<h3>Admin Dashboard</h3>
<div class="row"><div class="col-4"><div class="card card-body">Users: {{ $usersCount }}</div></div><div class="col-4"><div class="card card-body">Exams: {{ $examsCount }}</div></div></div>
@endsection

@extends('layouts.app')
@section('content')
<div class="card shadow-sm">
  <div class="card-body p-5">
    <h1>College Online Examination System</h1>
    <p class="text-muted">Secure, faculty-controlled and scalable exam platform for 500 concurrent students.</p>
    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
    <a href="{{ route('register.student') }}" class="btn btn-outline-secondary">Student Register</a>
    <a href="{{ route('register.faculty') }}" class="btn btn-outline-secondary">Faculty Register</a>
  </div>
</div>
@endsection

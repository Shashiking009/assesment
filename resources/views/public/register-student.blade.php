@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('register.student.store') }}" class="card card-body">
@csrf
<h4>Student Registration</h4>
<div class="row g-3">
<div class="col-md-4"><input name="name" class="form-control" placeholder="Name" required></div>
<div class="col-md-4"><input name="roll_number" class="form-control" placeholder="Roll Number" required></div>
<div class="col-md-4"><input name="branch" class="form-control" placeholder="Branch" required></div>
<div class="col-md-3"><input name="section" class="form-control" placeholder="Section" required></div>
<div class="col-md-3"><input name="mobile_number" class="form-control" placeholder="Mobile Number" required></div>
<div class="col-md-3"><input name="email" class="form-control" placeholder="Gmail" required></div>
<div class="col-md-3"><input name="guardian_name" class="form-control" placeholder="Father/Guardian Name" required></div>
<div class="col-md-3"><input name="guardian_mobile" class="form-control" placeholder="Father Mobile Number" required></div>
<div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
<div class="col-md-3"><input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required></div>
</div>
<button class="btn btn-primary mt-3">Register</button>
</form>
@endsection

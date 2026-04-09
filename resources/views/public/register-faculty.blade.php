@extends('layouts.app')
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ route('register.faculty.store') }}" class="card card-body">
@csrf
<h4>Faculty Registration</h4>
<div class="row g-3">
<div class="col-md-3"><input name="name" class="form-control" placeholder="Name" required></div>
<div class="col-md-3"><input name="mobile_number" class="form-control" placeholder="Mobile Number" required></div>
<div class="col-md-3"><input name="email" class="form-control" placeholder="Email" required></div>
<div class="col-md-3"><input type="file" name="id_card" class="form-control" required></div>
<div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
<div class="col-md-3"><input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required></div>
</div>
<button class="btn btn-primary mt-3">Register</button>
</form>
@endsection

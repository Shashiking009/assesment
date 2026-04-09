@extends('layouts.app')
@section('content')
<div class="row justify-content-center"><div class="col-4">
<form class="card card-body" method="POST" action="{{ route('login.store') }}">
@csrf
<h4 class="mb-3">Login</h4>
<input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
<button class="btn btn-primary">Sign In</button>
</form>
</div></div>
@endsection

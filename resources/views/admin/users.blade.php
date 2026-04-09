@extends('layouts.app')
@section('content')
<h3>Manage Users</h3>
<table class="table bg-white"><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th></tr>
@foreach($users as $user)
<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role->name }}</td><td>{{ $user->is_active ? 'Active':'Inactive' }}</td><td><form method="POST" action="{{ route('admin.users.toggle', $user) }}">@csrf<button class="btn btn-sm btn-secondary">Toggle</button></form></td></tr>
@endforeach
</table>
@endsection

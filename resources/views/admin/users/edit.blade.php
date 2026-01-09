@extends('layouts.app')

@section('content')
<h3>Edit User</h3>



<form method="POST" action="{{ route('users.update', $user) }}">
@csrf @method('PUT')

<div class="mb-3">
    <label>Name</label>
    <input name="name" value="{{ $user->name }}" class="form-control">
</div>

<div class="mb-3">
    <label>Role</label>
    <select name="role" class="form-control">
        <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
        <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
    </select>
</div>

<button class="btn btn-success">Update</button>
</form>
@endsection

@extends('layouts.app')

@section('content')
<h3>Admin Dashboard</h3>
<a href="{{ url('admin/users') }}" class="btn btn-primary">Manage Users</a>
@endsection

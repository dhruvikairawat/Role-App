@extends('layouts.app')

@section('content')
<h3>User Dashboard</h3>
<p>Welcome, {{ auth()->user()->name }}</p>
<a href="{{ route('profile.edit') }}" class="btn btn-secondary">Edit Profile</a>
@endsection

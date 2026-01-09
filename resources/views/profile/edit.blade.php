@extends('layouts.app')

@section('content')
<h3>Edit Profile</h3>
<a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary mb-2">Back</a>
<form method="POST">
@csrf

<input class="form-control mb-2" name="name" value="{{ auth()->user()->name }}">
<button class="btn btn-primary">Save</button>
</form>
@endsection

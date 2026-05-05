@extends('layouts.app')

@section('content')

<h1>Users</h1>

@foreach($users as $user)

<div class="card">

<h3>{{ $user->name }}</h3>
<p>{{ $user->email }}</p>
<p>{{ $user->role }}</p>

</div>

@endforeach

@endsection
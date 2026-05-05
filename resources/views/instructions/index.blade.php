@extends('layouts.app')

@section('content')

<h1>Instructions</h1>

<div class="card-grid">

@foreach($instructions as $instruction)

<div class="card">

<h3>{{ $instruction->title }}</h3>

<p>{{ $instruction->description }}</p>

<a href="/instruction/{{ $instruction->id }}">Open</a>

</div>

@endforeach

</div>

@endsection
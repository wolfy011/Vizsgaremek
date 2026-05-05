@extends('layouts.app')

@section('content')

<h1>Dashboard</h1>

<div class="card-grid">

<div>

<h2>Latest Tasks</h2>

@foreach($tasks as $task)

<div class="card">
<h3>{{ $task->title }}</h3>
<p>{{ $task->description }}</p>
<a href="/task/{{ $task->id }}">Open</a>
</div>

@endforeach

</div>

<div>

<h2>Latest Instructions</h2>

@foreach($instructions as $instruction)

<div class="card">
<h3>{{ $instruction->title }}</h3>
<p>{{ $instruction->description }}</p>
<a href="/instruction/{{ $instruction->id }}">Open</a>
</div>

@endforeach

</div>

</div>

@endsection
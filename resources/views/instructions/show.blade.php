@extends('layouts.app')

@section('content')

<h1>{{ $instruction->title }}</h1>

<p>{{ $instruction->description }}</p>

@if($instruction->file)

<a href="/uploads/{{ $instruction->file }}">
Download File
</a>

@endif

@endsection
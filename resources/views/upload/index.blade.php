@extends('layouts.app')

@section('content')

<h1>Upload Material</h1>

<form method="POST" enctype="multipart/form-data">

@csrf

<label>Title</label>
<input type="text" name="title">

<label>Description</label>
<textarea name="description"></textarea>

<label>File</label>
<input type="file" name="file">

<button>Upload</button>

</form>

@endsection
@extends('layouts.app')

@section('content')

<div class="page-container">

    <h1 class="page-title">{{ $task->title }}</h1>

    <div class="card-grid">

        <!-- LEFT: Instructions -->
        <div class="card">
            <div class="card-title">Instructions</div>

            <div class="card-content">
                {{ $task->description }}
            </div>
        </div>

        <!-- RIGHT: Submit -->
        <div class="card">
            <div class="card-title">Submit Task</div>

            <form method="POST" action="/submit/{{ $task->id }}">
                @csrf

                <textarea name="answer" class="input" placeholder="Write your solution..."></textarea>

                <button class="btn" style="margin-top:10px;">
                    Submit
                </button>
            </form>
        </div>

    </div>

</div>

@endsection
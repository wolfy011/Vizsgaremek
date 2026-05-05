@extends('layouts.app')

@section('content')

<div class="page-container">

    <h1 class="page-title">Tasks</h1>

    <div class="card-grid">

        @foreach($tasks as $task)

            <div class="card {{ $task->completed ? 'completed' : '' }}" id="task-{{ $task->id }}">

                <div>
                    <div class="card-title">
                        {{ $task->title }}
                    </div>

                    <div class="card-content">
                        {{ $task->description }}
                    </div>
                </div>

                <div class="card-footer">

                    <a href="/task/{{ $task->id }}" class="btn">
                        Open Task
                    </a>

                    @if(!$task->completed)
                        <button class="btn" data-id="{{ $task->id }}" onclick="completeTask(this.dataset.id)">
                            ✔ Done
                        </button>
                    @else
                        <span style="color:#6ee7b7; margin-left:10px;">✔ Completed</span>
                    @endif

                </div>

            </div>

        @endforeach

    </div>

</div>


<script>
function completeTask(taskId) {
    fetch(`/api/tasks/${taskId}/complete`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const card = document.getElementById(`task-${taskId}`);
            card.classList.add('completed');

            card.querySelector('.card-footer').innerHTML =
                '<span style="color:#6ee7b7;">✔ Completed</span>';
        }
    });
}
</script>

@endsection
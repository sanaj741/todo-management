@extends('layouts.app')

@section('title', 'Show Task')

@section('content')
    <div>
        <h2>{{ $task->title }}</h2>
        <p>Status: {{ $task->status }}</p>
        <p>Created at: {{ $task->created_at }}</p>
        <p>Updated at: {{ $task->updated_at }}</p>
    </div>

    <div>
        <a href="{{ route('tasks.edit', $task->id) }}">Edit Task</a>
        <form method="post" action="{{ route('tasks.destroy', $task->id) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete Task</button>
        </form>
    </div>

    <div>
        <a href="{{ route('tasks.index') }}">Back to Tasks</a>
    </div>

@endsection
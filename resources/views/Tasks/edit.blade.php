@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <form method="post" action="{{route('tasks.update', $task->id)}}">
        @csrf
        @method('PUT')
        @include('tasks._form')
        <button type="submit">Update Task</button>
        <div>
        <a href="{{ route('tasks.index') }}">Back to Tasks</a>
        </div>
    </form>

@endsection
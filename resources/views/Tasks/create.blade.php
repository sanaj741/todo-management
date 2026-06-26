@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
    <form method="post" action="{{route('tasks.store')}}">
        @csrf
        @include('tasks._form')
        <button type="submit">Create Task</button>
        <div>
        <a href="{{ route('tasks.index') }}">Back to Tasks</a>
        </div>
    </form>

@endsection
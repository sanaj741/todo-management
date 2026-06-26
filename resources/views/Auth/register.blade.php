@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <form method="post" action="{{route('register')}}">
        @csrf
        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
        </div>
        <p style="color:red">
            @error('name')
                {{ $message }}
            @enderror
        </p>
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <p style="color:red">
            @error('email')
                {{ $message }}
            @enderror
        </p>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <p style="color:red">
            @error('password')
                {{ $message }}
            @enderror
        </p>
        <div>
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <p style="color:red">
            @error('password_confirmation')
                {{ $message }}
            @enderror
        </p>
        <button type="submit">Register</button>
        <div>
        <a href="{{ route('login.view') }}">Login</a>
        </div>
    </form>

@endsection
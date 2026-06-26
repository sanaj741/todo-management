@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <form method="post" action="{{route('login')}}">
        @csrf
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
        <button type="submit">Login</button>
        <div>
        <a href="{{ route('register.view') }}">Register</a>
        </div>
    </form>

@endsection
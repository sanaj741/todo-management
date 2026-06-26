<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected UserService $userService;
    
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function viewRegister(){
        return view('auth.register');
    }

    public function register(RegisterRequest $request){
        try{
            $this->userService->register($request->validated());
            
        }catch(\Exception $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

        return redirect()->route('login.view');
    }

    public function viewLogin(){
        return view('auth.login');
    }

    public function login(LoginRequest $request){
        try{
            $this->userService->login($request->validated());
            $request->session()->regenerate();
            
        }catch(\Exception $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

        return redirect()->route('tasks.index');

    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.view');
    }
}

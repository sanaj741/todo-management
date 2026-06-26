<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;

class UserService
{
    /**
     * Create a new class instance.
     */

    protected User $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }


    public function register(array $data)
    {
        return $this->model->create($data);
    }


    public function login(array $data)
    {
        if(Auth::attempt($data)){
            return Auth::user();
        }
        return new Exception('Invalid credentials');
    }
}

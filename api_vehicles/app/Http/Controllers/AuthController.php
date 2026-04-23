<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsersStoreRequest;
use App\Http\Requests\ValidationUsers;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }


    public function login()
    {
        $credentials = request(['email', 'password']);

        return $this->authService->verifyCredentials($credentials);

    }

    public function register(UsersStoreRequest $request)
    {
        $validates = $request->validated();

        return $this->authService->register($validates);

    }

    public function logout()
    {
        return $this->authService->logout();
    }
}

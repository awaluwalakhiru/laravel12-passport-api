<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Repository\AuthRepository;
use Illuminate\Http\Request;

class AuthenticationController extends Controller
{
    protected AuthRepository $authRepository;
    public function __construct(AuthRepository $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function register(RegisterRequest $request)
    {
        return $this->authRepository->register($request->validated());
    }

    public function login(LoginRequest $request)
    {
        return $this->authRepository->login($request->validated());
    }

    public function userDetail(Request $request)
    {
        return $this->authRepository->userDetail($request);
    }

    public function logout(Request $request)
    {
        return $this->authRepository->logout($request);
    }
}

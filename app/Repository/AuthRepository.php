<?php

namespace App\Repository;

use App\Interfaces\AuthInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AuthRepository implements AuthInterface
{
    public function register(array $data)
    {
        // Implement registration logic
        $name = $data['name'];
        $email = $data['email'];
        $password = $data['password'];
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);
        return response()->json(['message' => 'User registered successfully'], Response::HTTP_CREATED);
    }

    public function login(array $data)
    {
        // Implement login logic
        $email = $data['email'];
        $password = $data['password'];
        if (!Auth::attempt(['email' => $email, 'password' => $password])) {
            return response()->json(['message' => 'Invalid credentials'], Response::HTTP_UNAUTHORIZED);
        }

        /** @var \App\Models\User $user*/
        $user = Auth::user();
        $token = $user->createToken('jwt')->accessToken;

        return response()->json(['token' => $token], Response::HTTP_OK);
    }

    public function userDetail(object $request)
    {
        // Implement user detail retrieval logic
        $user = Auth::user();
        return response()->json($user, Response::HTTP_OK);
    }

    public function logout(object $request)
    {
        // Implement logout logic
        $user = Auth::user();
        $user->token()->revoke();
        return response()->json(['message' => 'Logged out successfully'], Response::HTTP_OK);
    }
}

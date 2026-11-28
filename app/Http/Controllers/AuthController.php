<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}  //Constructor Injection

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register(
            $request->validated()
        );
        return response()->json([
            'message' => 'Registration successful',
            'user' => $result['user'],
            'token' => $result['token'],
        ], 201);
    }
    public function login(LoginRequest $req):JsonResponse
    {
        $result = $this->authService->login(
            $req->validated()
        );
        return response()->json([
            'message' => 'Login successful',
            'user' => [
                'id' => $result['user']->id,
                'name' => $result['user']->name,
                'email' => $result['user']->email,
            ],
            'token' => $result['token'],
        ], 200);
    }
    public function logout(Request $req) : JsonResponse
    {
        $this->authService->logout($req->user());
          return response()->json([
        'message' => 'Logout successful',
    ], 200);
    }
    public function me(Request $req) : UserResource
    {
       return new UserResource($req->user());
    }
    }


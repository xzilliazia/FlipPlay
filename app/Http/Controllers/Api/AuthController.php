<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\ApiToken;
use App\Models\User;
use App\Services\JwtTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request, JwtTokenService $tokens): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create($validated);
        $user->refresh();

        return $this->tokenResponse($request, $user, $tokens, 201);
    }

    public function login(Request $request, JwtTokenService $tokens): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $user = User::query()->where('email', $validated['email'])->first();

        if ($user === null || ! Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'The provided credentials are incorrect.'], 401);
        }

        return $this->tokenResponse($request, $user, $tokens);
    }

    public function me(Request $request): UserResource
    {
        return UserResource::make($request->user());
    }

    public function logout(Request $request): JsonResponse
    {
        ApiToken::query()
            ->whereKey($request->attributes->get('jwt_token_id'))
            ->where('user_id', $request->user()->id)
            ->delete();

        return response()->json(['message' => 'Logged out successfully.']);
    }

    private function tokenResponse(
        Request $request,
        User $user,
        JwtTokenService $tokens,
        int $status = 200
    ): JsonResponse {
        $issued = $tokens->issue($user);

        return response()->json([
            ...$issued,
            'token_type' => 'Bearer',
            'user' => UserResource::make($user)->resolve($request),
        ], $status);
    }
}

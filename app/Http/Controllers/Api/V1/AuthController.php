<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Requests\Api\V1\Auth\RegisterRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * POST /api/v1/auth/register — Crea una cuenta (rol `user`) y devuelve un token.
     *
     * Respuestas: 201 {token, token_type, user} · 422 validación.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create($request->safe()->except('device_name'));

        return $this->tokenResponse($user, $request->input('device_name'), 201);
    }

    /**
     * POST /api/v1/auth/login — Devuelve un token de Sanctum.
     *
     * Respuestas: 200 {token, token_type, user} · 422 credenciales inválidas · 429 demasiados intentos.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', mb_strtolower($request->input('email')))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        return $this->tokenResponse($user, $request->input('device_name'));
    }

    /**
     * POST /api/v1/auth/logout — Revoca el token con el que se hizo la petición.
     *
     * Respuestas: 204 · 401.
     */
    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    /**
     * GET /api/v1/auth/me — Usuario autenticado.
     *
     * Respuestas: 200 UserResource · 401.
     */
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    private function tokenResponse(User $user, ?string $device, int $status = 200): JsonResponse
    {
        return response()->json([
            'token' => $user->createToken($device ?: 'api')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ], $status);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller 
{
    /**
     * Iniciar sesión.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
            'estado' => 'activo',
        ];

        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json([
                'message' => 'Credenciales incorrectas o usuario inactivo.',
            ], 401);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Consultar el usuario autenticado.
     */
    public function me(): JsonResponse
    {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado.',
            ], 404);
        }

        $user->load('rol');

        return response()->json([
            'user' => [
                'id' => $user->id_usuario,
                'nombre' => $user->nombre,
                'email' => $user->email,
                'estado' => $user->estado,
            ],

            'role' => $user->getRolName(),

            'permissions' => $user->getPermissions(),

        ], 200);
    }

    /**
     * Cerrar sesión.
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Sesión cerrada correctamente.',
        ], 200);
    }

    /**
     * Renovar el token.
     */
    public function refresh(): JsonResponse
    {
        $token = auth('api')->refresh();

        return $this->respondWithToken($token);
    }

    /**
     * Respuesta estándar del token.
     */
    protected function respondWithToken(string $token): JsonResponse
    {
        $user = auth('api')->user();

        $user->load('rol');

        return response()->json([
            'access_token' => $token,

            'token_type' => 'bearer',

            'expires_in' => auth('api')->factory()->getTTL() * 60,

            'user' => [
                'id' => $user->id_usuario,
                'nombre' => $user->nombre,
                'email' => $user->email,
                'role' => $user->getRolName(),
                'permissions' => $user->getPermissions(),
            ],

        ], 200);
    }
}

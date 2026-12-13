<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use Illuminate\Http\Request;
use App\Http\Services\AuthService;
use Illuminate\Support\Facades\Log;
use Exception;


class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }    /**     * @OA\Post(     *     path="/api/register",     *     summary="Register a user",     *     tags={"Authentication"},     *     @OA\RequestBody(     *         required=true,     *         @OA\JsonContent(     *             required={"name","email","password"},     *             @OA\Property(property="name", type="string", example="Juan Pérez"),     *             @OA\Property(property="email", type="string", format="email", example="juan@example.com"),     *             @OA\Property(property="password", type="string", format="password", example="secret123")     *         )     *     ),     *     @OA\Response(     *         response=201,     *         description="User registered successfully",     *         @OA\JsonContent(     *             @OA\Property(property="user", type="object"),     *             @OA\Property(property="token", type="string", example="jwt.token.here")     *         )     *     ),     *     @OA\Response(     *         response=400,     *         description="Invalid data"     *     ),     *     @OA\Response(     *         response=500,     *         description="Internal server error"     *     )     * )     */
  public function register(AuthRequest $request)
    {
        try {
            $data = $this->authService->register($request->validated());

            Log::info('User registered:', ['email' => $request->input('email')]);

            return response()->json([
                'message' => 'User registered successfully.',
                'user' => $data['user'],
                'token' => $data['token'],
                'token_type' => $data['token_type'],
            ], 201);
        } catch (Exception $e) {
            Log::error('Error while registering user: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'Failed to register user.',
            ], 500);
        }
    }
    /**     * @OA\Post(     *     path="/api/login",     *     summary="Iniciar sesión",     *     tags={"Autenticación"},     *     @OA\RequestBody(     *         required=true,     *         @OA\JsonContent(     *             required={"email","password"},     *             @OA\Property(property="email", type="string", format="email", example="juan@example.com"),     *             @OA\Property(property="password", type="string", format="password", example="secret123")     *         )     *     ),     *     @OA\Response(     *         response=200,     *         description="Inicio de sesión exitoso",     *         @OA\JsonContent(     *             @OA\Property(property="token", type="string", example="jwt.token.aquí")     *         )     *     ),     *     @OA\Response(     *         response=401,     *         description="Credenciales inválidas"     *     )     * )     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $result = $this->authService->login($credentials);

        if (! $result) {
            return response()->json([
                'message' => 'Invalid credentials.',
            ], 401);
        }

        return response()->json([
            'message' => 'Login successful.',
            'user' => $result['user'],
            'token' => $result['token'],
            'token_type' => $result['token_type'],
        ]);
    }
}

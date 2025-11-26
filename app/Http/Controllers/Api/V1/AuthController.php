<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct() {}

    /**
     * @OA\Post(
     * path="/api/v1/auth/login",
     * summary="Login with email and password",
     * operationId="loginUser",
     * tags={"User"},
     * @OA\RequestBody(
     *   required=true,
     * @OA\JsonContent(
     *  required={"email","password"},
     * @OA\Property(property="email", type="string", format="email", example="fedegallar2006@hotmail.com"),
     * @OA\Property(property="password", type="string", format="password", example="123456"),
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Successful operation"
     * )
     * )
     */
    public function login(Request $request)
    {
        try {
            $data = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string|min:6',
            ]);
            $token = Auth::setTTL(1440 * 45)->attempt($data);
            return $token;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode() ?: 422);
        }
    }

    /**
     * @OA\Get(
     *  path="/api/v1/auth/me",
     *  operationId="getAuthenticatedUser",
     *  summary="Get authenticated user data",
     *  tags={"User"},
     *  security={{"bearerAuth": {}}},
     *  @OA\Response(
     *      response="200",
     *      description="Datos del usuario autenticado",
     *      @OA\JsonContent(ref="#/components/schemas/User")
     *  )
     * )
     */
    public function me()
    {   
        try {
            $user = Auth::user();
            $user = $user->toArray();
            return $user;
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode() ?: 422);
        }
    }


    /**
     * @OA\Post(
     *  path="/api/v1/auth/logout",
     *  operationId="logoutUser",
     *  summary="Logout user",
     *  tags={"User"},
     *  security={{"bearerAuth": {}}},
     *  @OA\Response(
     *      response="200",
     *      description="User logged out",
     *      @OA\JsonContent(ref="#/components/schemas/User")
     *  )
     * )
     */
    public function logout()
    {
        try {
            Auth::logout();
            return response()->json(['message' => 'Successfully logged out']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode() ?: 422);
        }
    }

    /**
     * @OA\Post(
     *  path="/api/v1/auth/refresh",
     *  operationId="refreshToken",
     *  summary="Refresh JWT token",
     *  tags={"User"},
     *  security={{"bearerAuth": {}}},
     *  @OA\Response(
     *      response="200",
     *      description="Refreshed token"
     *  )
     * )
     */
    public function refresh()
    {
        try {
            $token = Auth::setTTL(1440 * 45)->refresh();
            return [
                'access_token' => $token,
                'token_type' => 'bearer',
            ];
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode() ?: 422);
        }
    }

    /**
     * @OA\Get(
     *  path="/api/v1/auth/validate-token",
     *  operationId="validateToken",
     *  summary="Validate JWT token",
     *  tags={"User"},
     *  security={{"bearerAuth": {}}},
     *  @OA\Response(
     *      response="200",
     *      description="Returns token validity status"
     *  )
     * )
     */
    public function validateToken()
    {
        try {
            return response()->json(['valid' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode() ?: 422);
        }
    }

}

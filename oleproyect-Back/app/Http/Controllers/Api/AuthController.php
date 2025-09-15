<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Models\RefreshToken;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AuthController extends Controller
{
    private $tokenExpiration = 60; // minutos para el JWT
    private $refreshTokenExpiration = 30; // días para el refresh token

    /**
     * Ejecuta el procedimiento almacenado para obtener perfiles
     */
    private function getPerfilData($userId, $idPerfil = null, $idRoles = null)
    {
        return DB::select('CALL USP_ADMINISTRACION_PERFIL_LISTAR_LOGIN(?,?,?)', [
            $userId,
            $idPerfil,
            $idRoles
        ]);
    }

    /**
     * Combina los datos del usuario con el conteo de perfiles
     */
    private function mergeUserWithProfileCount($user, $profileData)
    {
        return array_merge(
            $user->toArray(),
            ['count' => count($profileData)]
        );
    }

    /**
     * Genera tokens para el usuario
     */
    private function generateTokens($user)
    {
        // Generar JWT token
        $token = JWTAuth::claims([
            'id' => $user->id,
            'exp' => Carbon::now()->addMinutes($this->tokenExpiration)->timestamp
        ])->fromUser($user);

        // Generar refresh token
        $refreshToken = RefreshToken::generateToken($user->id, $this->refreshTokenExpiration);

        return [
            'token' => $token,
            'refreshToken' => $refreshToken->token,
            'tokenExpires' => Carbon::now()->addMinutes($this->tokenExpiration)->timestamp,
            'refreshTokenExpires' => $refreshToken->expires_at->timestamp
        ];
    }

    /**
     * Maneja el login del usuario
     */
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (!Auth::attempt($credentials)) {
            return response([
                'msg' => "Provided Email Address or Password is Incorrect",
                'message' => "Provided Email Address or Password is Incorrect",
                'status' => 422,
            ], 422);
        }

        $user = auth()->user();
        $tokens = $this->generateTokens($user);
        $perfilData = $this->getPerfilData($user->id);

        return response([
            'status' => 200,
            'token' => $tokens['token'],
            'user' => $this->mergeUserWithProfileCount($user, $perfilData),
            'perfil' => $perfilData,
            'refreshToken' => $tokens['refreshToken'],
        ]);

        // return response([
        //     'code' => 200,
        //     'message' => 'ok',
        //     'result' => [
        //         'refreshToken' => $tokens['refreshToken'],
        //         'token' => $tokens['token'],
        //         'tokenExpires' => $tokens['tokenExpires'],
        //         'refreshTokenExpires' => $tokens['refreshTokenExpires'],
        //         'success' => true,
        //         'user' => $this->mergeUserWithProfileCount($user, $perfilData),
        //         'perfil' => $perfilData,
        //     ]
        // ]);
    }

    /**
     * Refresca el token usando el refresh token
     */
    public function refresh(Request $request)
    {
        $request->validate([
            'refreshToken' => 'required|string'
        ]);

        // Buscar el refresh token
        $refreshToken = RefreshToken::where('token', $request->refreshToken)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$refreshToken) {
            return response([
                'code' => 401,
                'message' => 'Refresh token inválido o expirado',
                'success' => false
            ], 401);
        }

        // Obtener el usuario
        $user = $refreshToken->user;

        // Eliminar el refresh token usado
        $refreshToken->delete();

        // Generar nuevos tokens
        $tokens = $this->generateTokens($user);
        $perfilData = $this->getPerfilData($user->id);

        return response([
            'code' => 200,
            'message' => 'Token refrescado exitosamente',
            'result' => [
                'refreshToken' => $tokens['refreshToken'],
                'token' => $tokens['token'],
                'tokenExpires' => $tokens['tokenExpires'],
                'refreshTokenExpires' => $tokens['refreshTokenExpires'],
                'success' => true,
                'user' => $this->mergeUserWithProfileCount($user, $perfilData),
            ]
        ]);
    }

    /**
     * Cierra la sesión y elimina los tokens
     */
    public function logout(Request $request)
    {
        $request->validate([
            'refreshToken' => 'required|string'
        ]);

        // Eliminar el refresh token
        RefreshToken::where('token', $request->refreshToken)->delete();

        // Invalidar el JWT token
        JWTAuth::invalidate(JWTAuth::getToken());

        return response([
            'code' => 200,
            'message' => 'Sesión cerrada exitosamente',
            'success' => true
        ]);
    }

    /**
     * Valida la conexión del usuario
     */
    public function validar_conexion(Request $request)
    {
        $user = auth()->user();
        $perfilData = $this->getPerfilData($user->id);

        return response([
            'status' => 200,
            'token' => null,
            'user' => $user,
            'perfil' => $perfilData,
        ]);
    }

    /**
     * Valida el perfil del usuario
     */
    public function validar_perfil(Request $request)
    {
        $user = auth()->user();
        $perfilData = $this->getPerfilData($user->id);

        return response([
            'status' => 200,
            'user' => $this->mergeUserWithProfileCount($user, $perfilData),
            'perfil' => $perfilData,
        ]);
    }
}
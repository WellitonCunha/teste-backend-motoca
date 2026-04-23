<?php

namespace App\Services;

use App\Models\User;
use App\Traits\ApiResponse;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthService {

    public function verifyCredentials($credentials) {

        $user = User::where('email', $credentials['email'])->first();
        
        if(!$user) {
            return response()->json(['error' => 'Usuário não encontrado!'], 401);
        }

        try {
            if (!$token = JWTAuth::attempt($credentials)) { 
                    return response()->json(['error' => 'Credenciais inválidas'], 401);
                }
            } catch (JWTException $e) {
                return response()->json(['error' => 'Não foi possível criar o token'], 500);
            }

        return $this->respondWithToken($token);

    }

    public function register($validates) {

        $validates['password'] = bcrypt($validates['password']);

        $user = User::create($validates);

        $token = JWTAuth::fromUser($user);

        return $this->respondWithToken($token);

    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60
        ]);
    }

    public function logout() {

        JWTAuth::invalidate(JWTAuth::getToken());
        
        return response()->json(['message' => 'Logout realizado com sucesso']);

    }

}

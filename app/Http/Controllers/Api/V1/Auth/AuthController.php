<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends BaseApiController
{
    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Register a new user
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $user = $this->authService->register($request->validated());
            
            return $this->successResponse([
                'user' => new UserResource($user),
                'token' => $user->createToken('auth-token')->plainTextToken,
                'token_type' => 'Bearer'
            ], 'Utilisateur créé avec succès', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la création du compte', null, 500);
        }
    }

    /**
     * Login user
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login($request->validated());
            
            if (!$result['success']) {
                return $this->errorResponse($result['message'], null, 401);
            }

            return $this->successResponse([
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
                'token_type' => 'Bearer'
            ], 'Connexion réussie');
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la connexion', null, 500);
        }
    }

    /**
     * Get authenticated user
     */
    public function me(Request $request): JsonResponse
    {
        return $this->successResponse(new UserResource($request->user()));
    }

    /**
     * Logout user
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $request->user()->tokens()->delete();
            
            return $this->successResponse(null, 'Déconnexion réussie');
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la déconnexion', null, 500);
        }
    }

    /**
     * Refresh token
     */
    public function refresh(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $currentToken = $user->currentAccessToken();
            if ($currentToken) {
                $currentToken->delete();
            }
            
            $newToken = $user->createToken('auth-token')->plainTextToken;
            
            return $this->successResponse([
                'token' => $newToken,
                'token_type' => 'Bearer'
            ], 'Token rafraîchi avec succès');
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors du rafraîchissement du token', null, 500);
        }
    }

    /**
     * Send password reset link
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->forgotPassword($request->validated());
            
            if (!$result['success']) {
                return $this->errorResponse($result['message'], null, 400);
            }

            // En développement, on peut retourner le token pour les tests
            // En production, retirer le token de la réponse
            $responseData = [];
            if (config('app.env') !== 'production' && isset($result['reset_token'])) {
                $responseData['reset_token'] = $result['reset_token'];
            }

            return $this->successResponse($responseData, $result['message']);
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de l\'envoi du lien de réinitialisation', null, 500);
        }
    }

    /**
     * Reset password with token
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->resetPassword($request->validated());
            
            if (!$result['success']) {
                return $this->errorResponse($result['message'], null, 400);
            }

            return $this->successResponse(null, $result['message']);
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la réinitialisation du mot de passe', null, 500);
        }
    }
}
<?php

namespace App\Services;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService extends BaseService
{
    /**
     * Register a new user
     */
    public function register(array $data): User
    {
        try {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => UserRole::from($data['role']),
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'postal_code' => $data['postal_code'] ?? null,
                'country' => $data['country'] ?? 'France',
                'company_name' => $data['company_name'] ?? null,
                'siret' => $data['siret'] ?? null,
                'tva_number' => $data['tva_number'] ?? null,
                'is_active' => true,
                'is_verified' => false,
            ]);

            $this->logSuccess('register', 'User', $user->id);
            
            return $user;
        } catch (\Exception $e) {
            $this->handleException($e, 'register', 'User');
            throw $e;
        }
    }

    /**
     * Login user
     */
    public function login(array $credentials): array
    {
        try {
            $user = User::where('email', $credentials['email'])->first();

            if (!$user || !Hash::check($credentials['password'], $user->password)) {
                return [
                    'success' => false,
                    'message' => 'Identifiants incorrects'
                ];
            }

            if (!$user->is_active) {
                return [
                    'success' => false,
                    'message' => 'Compte désactivé'
                ];
            }

            $token = $user->createToken('auth-token')->plainTextToken;

            $this->logSuccess('login', 'User', $user->id);

            return [
                'success' => true,
                'user' => $user,
                'token' => $token
            ];
        } catch (\Exception $e) {
            $this->handleException($e, 'login', 'User');
            return [
                'success' => false,
                'message' => 'Erreur de connexion'
            ];
        }
    }

    /**
     * Logout user
     */
    public function logout(User $user): bool
    {
        try {
            $user->tokens()->delete();
            
            $this->logSuccess('logout', 'User', $user->id);
            
            return true;
        } catch (\Exception $e) {
            $this->handleException($e, 'logout', 'User');
            return false;
        }
    }
}
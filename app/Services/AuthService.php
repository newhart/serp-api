<?php

namespace App\Services;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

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

    /**
     * Send password reset link
     */
    public function forgotPassword(array $data): array
    {
        try {
            $user = User::where('email', $data['email'])->first();

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'Aucun compte trouvé avec cette adresse email'
                ];
            }

            if (!$user->is_active) {
                return [
                    'success' => false,
                    'message' => 'Ce compte est désactivé'
                ];
            }

            // Générer un token de réinitialisation
            $token = Str::random(64);
            
            // Supprimer les anciens tokens pour cet email
            DB::table('password_reset_tokens')
                ->where('email', $data['email'])
                ->delete();

            // Créer un nouveau token
            DB::table('password_reset_tokens')->insert([
                'email' => $data['email'],
                'token' => Hash::make($token),
                'created_at' => now()
            ]);

            // TODO: Envoyer l'email avec le token
            // Pour le moment, on retourne le token dans la réponse (à retirer en production)
            
            $this->logSuccess('forgot_password', 'User', $user->id);

            return [
                'success' => true,
                'message' => 'Un lien de réinitialisation a été envoyé à votre adresse email',
                'reset_token' => $token // À retirer en production
            ];
        } catch (\Exception $e) {
            $this->handleException($e, 'forgot_password', 'User');
            return [
                'success' => false,
                'message' => 'Erreur lors de l\'envoi du lien de réinitialisation'
            ];
        }
    }

    /**
     * Reset user password
     */
    public function resetPassword(array $data): array
    {
        try {
            $user = User::where('email', $data['email'])->first();

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'Utilisateur introuvable'
                ];
            }

            // Vérifier le token
            $resetRecord = DB::table('password_reset_tokens')
                ->where('email', $data['email'])
                ->first();

            if (!$resetRecord) {
                return [
                    'success' => false,
                    'message' => 'Token de réinitialisation invalide'
                ];
            }

            // Vérifier si le token correspond
            if (!Hash::check($data['token'], $resetRecord->token)) {
                return [
                    'success' => false,
                    'message' => 'Token de réinitialisation invalide'
                ];
            }

            // Vérifier si le token n'a pas expiré (60 minutes)
            $tokenAge = now()->diffInMinutes($resetRecord->created_at);
            if ($tokenAge > 60) {
                DB::table('password_reset_tokens')
                    ->where('email', $data['email'])
                    ->delete();
                    
                return [
                    'success' => false,
                    'message' => 'Le token de réinitialisation a expiré'
                ];
            }

            // Mettre à jour le mot de passe
            $user->update([
                'password' => Hash::make($data['password'])
            ]);

            // Supprimer le token utilisé
            DB::table('password_reset_tokens')
                ->where('email', $data['email'])
                ->delete();

            // Révoquer tous les tokens existants
            $user->tokens()->delete();

            $this->logSuccess('reset_password', 'User', $user->id);

            return [
                'success' => true,
                'message' => 'Mot de passe réinitialisé avec succès'
            ];
        } catch (\Exception $e) {
            $this->handleException($e, 'reset_password', 'User');
            return [
                'success' => false,
                'message' => 'Erreur lors de la réinitialisation du mot de passe'
            ];
        }
    }
}
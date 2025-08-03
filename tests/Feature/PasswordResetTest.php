<?php

namespace Tests\Feature;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'role' => UserRole::CLIENT,
            'is_active' => true,
            'is_verified' => false
        ]);
    }

    public function test_user_can_request_password_reset(): void
    {
        $response = $this->postJson('/api/v1/auth/forgot-password', [
            'email' => $this->user->email
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Un lien de réinitialisation a été envoyé à votre adresse email'
                ]);

        // Vérifier que le token a été créé en base
        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => $this->user->email
        ]);
    }

    public function test_user_cannot_request_reset_for_nonexistent_email(): void
    {
        $response = $this->postJson('/api/v1/auth/forgot-password', [
            'email' => 'nonexistent@example.com'
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
    }

    public function test_user_cannot_request_reset_for_inactive_account(): void
    {
        $this->user->update(['is_active' => false]);

        $response = $this->postJson('/api/v1/auth/forgot-password', [
            'email' => $this->user->email
        ]);

        $response->assertStatus(400)
                ->assertJson([
                    'success' => false,
                    'message' => 'Ce compte est désactivé'
                ]);
    }

    public function test_user_can_reset_password_with_valid_token(): void
    {
        // Créer un token de réinitialisation
        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => $this->user->email,
            'token' => Hash::make($token),
            'created_at' => now()
        ]);

        $newPassword = 'NewPassword123!';

        $response = $this->postJson('/api/v1/auth/reset-password', [
            'token' => $token,
            'email' => $this->user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Mot de passe réinitialisé avec succès'
                ]);

        // Vérifier que le mot de passe a changé
        $this->user->refresh();
        $this->assertTrue(Hash::check($newPassword, $this->user->password));

        // Vérifier que le token a été supprimé
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $this->user->email
        ]);
    }

    public function test_user_cannot_reset_password_with_invalid_token(): void
    {
        $response = $this->postJson('/api/v1/auth/reset-password', [
            'token' => 'invalid-token',
            'email' => $this->user->email,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!'
        ]);

        $response->assertStatus(400)
                ->assertJson([
                    'success' => false,
                    'message' => 'Token de réinitialisation invalide'
                ]);
    }

    public function test_user_cannot_reset_password_with_expired_token(): void
    {
        $token = Str::random(64);
        
        // Créer un token expiré (plus de 60 minutes)
        DB::table('password_reset_tokens')->insert([
            'email' => $this->user->email,
            'token' => Hash::make($token),
            'created_at' => now()->subHours(2)
        ]);

        $response = $this->postJson('/api/v1/auth/reset-password', [
            'token' => $token,
            'email' => $this->user->email,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!'
        ]);

        $response->assertStatus(400)
                ->assertJson([
                    'success' => false,
                    'message' => 'Le token de réinitialisation a expiré'
                ]);
    }

    public function test_password_reset_validation_rules(): void
    {
        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => $this->user->email,
            'token' => Hash::make($token),
            'created_at' => now()
        ]);

        $response = $this->postJson('/api/v1/auth/reset-password', [
            'token' => $token,
            'email' => $this->user->email,
            'password' => '123', // Mot de passe faible
            'password_confirmation' => '456' // Confirmation différente
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['password']);
    }

    public function test_forgot_password_validation_rules(): void
    {
        $response = $this->postJson('/api/v1/auth/forgot-password', [
            'email' => 'invalid-email'
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
    }

    public function test_password_reset_revokes_all_tokens(): void
    {
        // Créer quelques tokens pour l'utilisateur
        $token1 = $this->user->createToken('token1')->plainTextToken;
        $token2 = $this->user->createToken('token2')->plainTextToken;

        $this->assertEquals(2, $this->user->tokens()->count());

        // Créer un token de réinitialisation
        $resetToken = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => $this->user->email,
            'token' => Hash::make($resetToken),
            'created_at' => now()
        ]);

        // Réinitialiser le mot de passe
        $this->postJson('/api/v1/auth/reset-password', [
            'token' => $resetToken,
            'email' => $this->user->email,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!'
        ]);

        // Vérifier que tous les tokens ont été révoqués
        $this->user->refresh();
        $this->assertEquals(0, $this->user->tokens()->count());
    }
}
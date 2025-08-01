<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Enums\UserRole;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => fake()->randomElement(UserRole::cases()),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'postal_code' => fake()->postcode(),
            'country' => 'France',
            'is_verified' => fake()->boolean(80),
            'is_active' => true,
            'profile_image' => null,
            'company_name' => fake()->optional(0.3)->company(),
            'siret' => fake()->optional(0.2)->numerify('##############'),
            'tva_number' => fake()->optional(0.2)->regexify('FR[0-9]{11}'),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
            'is_verified' => false,
        ]);
    }

    /**
     * Indicate that the user should be inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Create a CLIENT user.
     */
    public function client(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::CLIENT,
            'company_name' => null,
            'siret' => null,
            'tva_number' => null,
        ]);
    }

    /**
     * Create a VENDEUR user.
     */
    public function seller(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::VENDEUR,
            'company_name' => fake()->company(),
            'siret' => fake()->numerify('##############'),
            'tva_number' => fake()->regexify('FR[0-9]{11}'),
        ]);
    }

    /**
     * Create a TRANSPORTEUR user.
     */
    public function transporter(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::TRANSPORTEUR,
            'company_name' => fake()->company(),
            'siret' => fake()->numerify('##############'),
            'tva_number' => fake()->regexify('FR[0-9]{11}'),
        ]);
    }

    /**
     * Create a MECANICIEN user.
     */
    public function mechanic(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::MECANICIEN,
            'company_name' => fake()->optional(0.5)->company(),
            'siret' => fake()->optional(0.5)->numerify('##############'),
        ]);
    }

    /**
     * Create a GARAGE user.
     */
    public function garage(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::GARAGE,
            'company_name' => fake()->company(),
            'siret' => fake()->numerify('##############'),
            'tva_number' => fake()->regexify('FR[0-9]{11}'),
        ]);
    }

    /**
     * Create a GROSSISTE user.
     */
    public function wholesaler(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::GROSSISTE,
            'company_name' => fake()->company(),
            'siret' => fake()->numerify('##############'),
            'tva_number' => fake()->regexify('FR[0-9]{11}'),
        ]);
    }

    /**
     * Create a PARTICULIER user.
     */
    public function individual(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::PARTICULIER,
            'company_name' => null,
            'siret' => null,
            'tva_number' => null,
        ]);
    }
}